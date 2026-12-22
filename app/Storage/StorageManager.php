<?php

declare(strict_types=1);

final class StorageManager
{
    public function __construct(private string $projectRoot)
    {
        $this->projectRoot = rtrim($projectRoot, '/\\');
    }

    public static function forProject(?string $projectRoot = null): self
    {
        return new self($projectRoot ?? dirname(__DIR__, 2));
    }

    public function absolute(string $relativePath): string
    {
        $relativePath = $this->normalizeRelative($relativePath);
        return $this->projectRoot.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
    }

    public function ensureDirectory(string $relativeDirectory): string
    {
        $absolute = $this->absolute($relativeDirectory);
        if (!is_dir($absolute) && !mkdir($absolute, 0750, true) && !is_dir($absolute)) {
            throw new RuntimeException('No se pudo preparar el almacenamiento privado.');
        }
        return $absolute;
    }

    /**
     * @param array<string,string> $allowedMime
     * @return array{relative_path:string,stored_name:string,original_name:string,size:int,mime:string}
     */
    public function storeUpload(array $file, string $relativeDirectory, array $allowedMime, int $maxBytes): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Error al recibir el archivo.');
        }
        $tmp = (string)($file['tmp_name'] ?? '');
        $size = (int)($file['size'] ?? 0);
        if (!is_uploaded_file($tmp) || $size < 1 || $size > $maxBytes) {
            throw new RuntimeException('El archivo no es válido o supera el tamaño permitido.');
        }
        $mime = (string)(new finfo(FILEINFO_MIME_TYPE))->file($tmp);
        if (!isset($allowedMime[$mime])) {
            throw new RuntimeException('Tipo real de archivo no permitido.');
        }
        $storedName = bin2hex(random_bytes(20)).'.'.$allowedMime[$mime];
        $relativeDirectory = $this->normalizeRelative($relativeDirectory);
        $destination = $this->ensureDirectory($relativeDirectory).DIRECTORY_SEPARATOR.$storedName;
        if (!move_uploaded_file($tmp, $destination)) {
            throw new RuntimeException('No se pudo guardar el archivo.');
        }
        @chmod($destination, 0640);
        return [
            'relative_path' => $relativeDirectory.'/'.$storedName,
            'stored_name' => $storedName,
            'original_name' => $this->sanitizeOriginalName((string)($file['name'] ?? 'documento')),
            'size' => $size,
            'mime' => $mime,
        ];
    }

    /** @param string[] $allowedRoots */
    public function resolve(?string $relativePath, array $allowedRoots): ?string
    {
        if ($relativePath === null || trim($relativePath) === '') return null;
        try {
            $candidate = $this->absolute($relativePath);
        } catch (InvalidArgumentException) {
            return null;
        }
        $real = realpath($candidate);
        if ($real === false || !is_file($real) || !is_readable($real)) return null;
        foreach ($allowedRoots as $root) {
            $rootReal = realpath($this->absolute($root));
            if ($rootReal !== false && str_starts_with($real, $rootReal.DIRECTORY_SEPARATOR)) return $real;
        }
        return null;
    }

    /** @param string[] $allowedRoots */
    public function delete(?string $relativePath, array $allowedRoots): bool
    {
        $resolved = $this->resolve($relativePath, $allowedRoots);
        return $resolved === null || @unlink($resolved);
    }

    private function normalizeRelative(string $path): string
    {
        $path = str_replace('\\', '/', trim($path));
        $path = trim($path, '/');
        if ($path === '' || preg_match('#(^|/)\.\.(/|$)#', $path) || preg_match('#^[A-Za-z]:#', $path)) {
            throw new InvalidArgumentException('Ruta de almacenamiento inválida.');
        }
        return preg_replace('#/+#', '/', $path) ?: $path;
    }

    private function sanitizeOriginalName(string $name): string
    {
        $name = basename(str_replace('\\', '/', $name));
        $name = preg_replace('/[^\pL\pN._ -]+/u', '_', $name) ?: 'documento';
        return mb_substr($name, 0, 180);
    }
}
