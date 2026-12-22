-- Evita que un prospecto o una oportunidad se conviertan más de una vez,
-- incluso ante dos solicitudes simultáneas.
ALTER TABLE conversiones_prospecto_cliente
    ADD UNIQUE KEY uq_conversion_prospecto (prospecto_id),
    ADD UNIQUE KEY uq_conversion_oportunidad (oportunidad_id);
