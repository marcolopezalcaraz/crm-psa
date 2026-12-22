<?php
/**
 * Servicio de Email para Russell Bedford Paraguay
 * Configurado para usar el servidor de correo propio
 */

// Cargar PHPMailer desde Composer
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
}
require_once __DIR__ . '/config.php';

define('APP_SMTP_HOST', app_env('SMTP_HOST', 'localhost'));
define('APP_SMTP_PORT', (int) app_env('SMTP_PORT', '465'));
define('APP_SMTP_SECURE', app_env('SMTP_SECURE', 'ssl'));
define('APP_SMTP_USERNAME', app_env('SMTP_USERNAME', ''));
define('APP_SMTP_PASSWORD', app_env('SMTP_PASSWORD', ''));
define('APP_SMTP_FROM_EMAIL', app_env('SMTP_FROM_EMAIL', APP_SMTP_USERNAME));
define('APP_SMTP_FROM_NAME', app_env('SMTP_FROM_NAME', 'Russell Bedford Paraguay - App'));
define('APP_SMTP_REPLY_TO', app_env('SMTP_REPLY_TO', APP_SMTP_FROM_EMAIL));

// Configuración del servidor de correo
class EmailConfig {
    // Servidor SMTP
    const SMTP_HOST = APP_SMTP_HOST;
    const SMTP_PORT = APP_SMTP_PORT;
    const SMTP_SECURE = APP_SMTP_SECURE;
    
    // Credenciales
    const SMTP_USERNAME = APP_SMTP_USERNAME;
    const SMTP_PASSWORD = APP_SMTP_PASSWORD;
    
    // Configuración del remitente
    const FROM_EMAIL = APP_SMTP_FROM_EMAIL;
    const FROM_NAME = APP_SMTP_FROM_NAME;
    const REPLY_TO = APP_SMTP_REPLY_TO;
}

class EmailService {
    private $mailer;
    
    public function __construct() {
        // Verificar si PHPMailer está disponible
        if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
            throw new Exception('PHPMailer no está instalado. Ejecuta: composer require phpmailer/phpmailer');
        }
        
        $this->mailer = new PHPMailer\PHPMailer\PHPMailer(true);
        $this->configureMailer();
    }
    
    private function configureMailer() {
        try {
            // Configuración del servidor
            $this->mailer->isSMTP();
            $this->mailer->Host = EmailConfig::SMTP_HOST;
            $this->mailer->Port = EmailConfig::SMTP_PORT;
            
            // Configuración de seguridad
            if (EmailConfig::SMTP_SECURE === 'tls') {
                $this->mailer->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            } elseif (EmailConfig::SMTP_SECURE === 'ssl') {
                $this->mailer->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
            }
            
            // Autenticación
            $this->mailer->SMTPAuth = true;
            $this->mailer->Timeout = (int)app_env('SMTP_TIMEOUT','15');
            $this->mailer->Username = EmailConfig::SMTP_USERNAME;
            $this->mailer->Password = EmailConfig::SMTP_PASSWORD;
            
            // Configuración del remitente
            $this->mailer->setFrom(EmailConfig::FROM_EMAIL, EmailConfig::FROM_NAME);
            $this->mailer->addReplyTo(EmailConfig::REPLY_TO, EmailConfig::FROM_NAME);
            
            // Configuración de caracteres
            $this->mailer->CharSet = 'UTF-8';
            $this->mailer->isHTML(true);
            
            // Configuración de debug (cambiar a false en producción)
            $this->mailer->SMTPDebug = 0;
            
        } catch (Exception $e) {
            throw new Exception('Error configurando el servidor de correo: ' . $e->getMessage());
        }
    }
    
    /**
     * Enviar email usando plantilla
     */
    public function enviarEmailPlantilla($to_email, $to_name, $plantilla_nombre, $variables = []) {
        try {
            global $pdo;
            
            // Obtener plantilla de la base de datos
            $stmt = $pdo->prepare("SELECT * FROM plantillas_email WHERE nombre = ? AND activa = TRUE");
            $stmt->execute([$plantilla_nombre]);
            $plantilla = $stmt->fetch();
            
            if (!$plantilla) {
                throw new Exception("Plantilla '$plantilla_nombre' no encontrada");
            }
            
            // Reemplazar variables en la plantilla
            $asunto = $this->reemplazarVariables($plantilla['asunto'], $variables);
            $contenido_html = $this->reemplazarVariables($plantilla['contenido_html'], $variables);
            $contenido_texto = $this->reemplazarVariables($plantilla['contenido_texto'], $variables);
            
            // Configurar destinatario
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($to_email, $to_name);
            
            // Configurar contenido
            $this->mailer->Subject = $asunto;
            $this->mailer->Body = $this->agregarEstilosEmail($contenido_html);
            $this->mailer->AltBody = $contenido_texto;
            
            // Enviar email
            $resultado = $this->mailer->send();
            
            // Log del envío
            $this->logEmail($to_email, $asunto, $resultado);
            
            return $resultado;
            
        } catch (Exception $e) {
            $this->logEmail($to_email, $asunto ?? 'Error', false, $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Enviar email simple
     * @param string $to_email Email del destinatario
     * @param string $to_name Nombre del destinatario
     * @param string $subject Asunto
     * @param string $html_content Contenido HTML
     * @param string $text_content Contenido texto plano (opcional)
     * @param array $cc_emails Array de emails para CC (opcional)
     * @param array $attachments Lista de ['path' => ruta_abs_o_rel, 'name' => nombre_adjunto]
     */
    public function enviarEmail($to_email, $to_name, $subject, $html_content, $text_content = '', $cc_emails = [], $attachments = []) {
        try {
            // Configurar destinatario
            $this->mailer->clearAddresses();
            $this->mailer->clearCCs();
            if (method_exists($this->mailer, 'clearAttachments')) {
                $this->mailer->clearAttachments();
            }
            $this->mailer->addAddress($to_email, $to_name);

            if (!empty($attachments) && is_array($attachments)) {
                foreach ($attachments as $att) {
                    $path = $att['path'] ?? '';
                    $name = $att['name'] ?? basename($path);
                    if ($path !== '' && is_readable($path)) {
                        $this->mailer->addAttachment($path, $name);
                    }
                }
            }
            
            // Agregar destinatarios en copia (CC)
            if (!empty($cc_emails) && is_array($cc_emails)) {
                foreach ($cc_emails as $cc_email) {
                    $cc_email = trim($cc_email);
                    if (!empty($cc_email) && filter_var($cc_email, FILTER_VALIDATE_EMAIL)) {
                        $this->mailer->addCC($cc_email);
                    }
                }
            }
            
            // Configurar contenido
            $this->mailer->Subject = $subject;
            $this->mailer->Body = $this->agregarEstilosEmail($html_content);
            $this->mailer->AltBody = $text_content ?: strip_tags($html_content);
            
            // Enviar email
            $resultado = $this->mailer->send();
            
            // Log del envío
            $this->logEmail($to_email, $subject, $resultado);
            
            return $resultado;
            
        } catch (Exception $e) {
            $this->logEmail($to_email, $subject, false, $e->getMessage());
            throw $e;
        }
    }

    /**
     * Enviar un correo usando una plantilla corporativa versionada.
     */
    public function enviarEmailCorporativo(
        $to_email,
        $to_name,
        $subject,
        $template,
        $variables = [],
        $cc_emails = [],
        $attachments = []
    ) {
        $rendered = $this->renderizarPlantillaCorporativa((string) $template, (array) $variables);

        return $this->enviarEmail(
            $to_email,
            $to_name,
            $subject,
            $rendered['html'],
            $rendered['text'],
            $cc_emails,
            $attachments
        );
    }

    /**
     * @return array{html:string,text:string}
     */
    private function renderizarPlantillaCorporativa(string $template, array $variables): array
    {
        if (!preg_match('#^[a-z0-9/_-]+$#', $template)) {
            throw new InvalidArgumentException('Nombre de plantilla de correo no válido.');
        }

        $emailRoot = realpath(dirname(__DIR__) . '/resources/emails');
        $templatePath = realpath(dirname(__DIR__) . '/resources/emails/' . $template . '.php');
        if ($emailRoot === false || $templatePath === false
            || !str_starts_with($templatePath, $emailRoot . DIRECTORY_SEPARATOR)
            || !is_readable($templatePath)) {
            throw new RuntimeException("Plantilla corporativa '{$template}' no encontrada.");
        }

        $emailData = require $templatePath;
        if (!is_array($emailData)) {
            throw new RuntimeException("La plantilla corporativa '{$template}' no devolvió una configuración válida.");
        }

        require_once $emailRoot . '/layouts/corporate.php';

        return [
            'html' => renderCorporateEmail($emailData),
            'text' => (string) ($emailData['text'] ?? strip_tags((string) ($emailData['content'] ?? ''))),
        ];
    }
    
    /**
     * Reemplazar variables en el contenido
     */
    private function reemplazarVariables($contenido, $variables) {
        foreach ($variables as $key => $value) {
            $contenido = str_replace('{' . $key . '}', $value, $contenido);
        }
        return $contenido;
    }
    
    /**
     * Agregar estilos CSS al email HTML
     */
    private function agregarEstilosEmail($html_content) {
        if (preg_match('/<(?:!doctype|html)\b/i', ltrim((string) $html_content))) {
            return $html_content;
        }

        $estilos = '
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .header { background-color: #1a5f7a; color: white; padding: 20px; text-align: center; }
            .content { padding: 20px; }
            .footer { background-color: #f8f9fa; padding: 15px; text-align: center; font-size: 12px; color: #666; }
            .btn { display: inline-block; padding: 10px 20px; background-color: #1a5f7a; color: white; text-decoration: none; border-radius: 5px; }
            .alert { padding: 15px; margin: 10px 0; border-radius: 5px; }
            .alert-info { background-color: #d1ecf1; border: 1px solid #bee5eb; color: #0c5460; }
            .alert-success { background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724; }
        </style>
        ';
        
        return $estilos . $html_content;
    }
    
    /**
     * Log de emails enviados
     */
    private function logEmail($to_email, $subject, $success, $error_message = '') {
        $log_dir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'logs';
        $log_file = $log_dir . DIRECTORY_SEPARATOR . 'emails_' . date('Y-m-d') . '.log';
        
        if (!is_dir($log_dir)) {
            mkdir($log_dir, 0755, true);
        }
        
        $timestamp = date('Y-m-d H:i:s');
        $status = $success ? 'ENVIADO' : 'ERROR';
        $log_message = "[$timestamp] [$status] To: $to_email | Subject: $subject";
        
        if (!$success && $error_message) {
            $log_message .= " | Error: $error_message";
        }
        
        $log_message .= "\n";
        file_put_contents($log_file, $log_message, FILE_APPEND | LOCK_EX);
    }
    
    /**
     * Probar conexión SMTP
     */
    public function probarConexion() {
        try {
            // Verificar que PHPMailer está disponible
            if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
                return false;
            }
            
            // Intentar crear una nueva instancia para probar la configuración
            $testMailer = new PHPMailer\PHPMailer\PHPMailer(true);
            
            // Configurar SMTP
            $testMailer->isSMTP();
            $testMailer->Host = EmailConfig::SMTP_HOST;
            $testMailer->Port = EmailConfig::SMTP_PORT;
            
            if (EmailConfig::SMTP_SECURE === 'tls') {
                $testMailer->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            } elseif (EmailConfig::SMTP_SECURE === 'ssl') {
                $testMailer->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
            }
            
            $testMailer->SMTPAuth = true;
            $testMailer->Username = EmailConfig::SMTP_USERNAME;
            $testMailer->Password = EmailConfig::SMTP_PASSWORD;
            
            // Configurar remitente
            $testMailer->setFrom(EmailConfig::FROM_EMAIL, EmailConfig::FROM_NAME);
            
            // Intentar conectar (esto es lo que realmente prueba la conexión)
            $testMailer->smtpConnect();
            
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}

/**
 * Función helper para usar el servicio de email
 */
function enviarEmailNotificacion($to_email, $to_name, $plantilla_nombre, $variables = []) {
    try {
        $emailService = new EmailService();
        return $emailService->enviarEmailPlantilla($to_email, $to_name, $plantilla_nombre, $variables);
    } catch (Exception $e) {
        error_log('Error enviando email: ' . $e->getMessage());
        return false;
    }
}

/**
 * Función helper para email simple
 */
function enviarEmailSimple($to_email, $to_name, $subject, $html_content, $text_content = '', $cc_emails = [], $attachments = []) {
    try {
        $emailService = new EmailService();
        return $emailService->enviarEmail($to_email, $to_name, $subject, $html_content, $text_content, $cc_emails, $attachments);
    } catch (Exception $e) {
        error_log('Error enviando email: ' . $e->getMessage());
        return false;
    }
}

/**
 * Función helper para plantillas corporativas versionadas.
 */
function enviarEmailCorporativo($to_email, $to_name, $subject, $template, $variables = [], $cc_emails = [], $attachments = []) {
    try {
        $emailService = new EmailService();
        return $emailService->enviarEmailCorporativo(
            $to_email,
            $to_name,
            $subject,
            $template,
            $variables,
            $cc_emails,
            $attachments
        );
    } catch (Exception $e) {
        error_log('Error enviando email corporativo: ' . $e->getMessage());
        return false;
    }
}
