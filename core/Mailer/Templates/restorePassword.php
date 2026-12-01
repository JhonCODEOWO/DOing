<h1>Restablecer contraseña</h1>
<p>Hola <?php echo $name ?>, has solicitado el restablecimiento de contraseña, si no has sido tú ignora este mensaje.</p>
<a href="<?php echo $_ENV['APP_HOST'] ?>/account/resetPassword/<?php echo $token ?>">Restablecer contraseña</a>
<p><strong>Nota: </strong>Si sigues recibiendo correos como este continuamente te recomendamos levantar un reporte para poder identificar a la persona que está intentando acceder a ella.</p>