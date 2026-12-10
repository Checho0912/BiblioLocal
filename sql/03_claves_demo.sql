-- Ejecutar este script SOLO si ya habías importado 02_datos_prueba_bibliolocal.sql antes
-- y necesitas actualizar las contraseñas de las cuentas de prueba a las documentadas en README.md.
--
-- Credenciales resultantes:
--   Administrador:  admin@bibliolocal.test           / Admin1234!
--   Bibliotecarios: bibliotecario1..5@bibliolocal.test / Biblio1234!

USE bibliolocal_db;

UPDATE personal
SET contrasena_hash = '$2y$12$m/vg2byal1SDPWiSFi2vIepgzPMBsMzSnpMwAN0li5FMt/lBSe4Om',
    cambiar_contrasena = 0
WHERE correo = 'admin@bibliolocal.test';

UPDATE personal
SET contrasena_hash = '$2y$12$1j7CpRshvWuOkz717WZ1y.ek/.Y5ahm8TQVdCT2qjp/YeTWmtz5Ie',
    cambiar_contrasena = 0
WHERE correo IN (
    'bibliotecario1@bibliolocal.test',
    'bibliotecario2@bibliolocal.test',
    'bibliotecario3@bibliolocal.test',
    'bibliotecario4@bibliolocal.test',
    'bibliotecario5@bibliolocal.test'
);
