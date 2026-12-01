<main class="reset">
    <div class="doing">
        <h1>DOing</h1>
        <p>Crea y administra tus actividades.</p>
    </div>
    <?php if(old('mailSent')): ?>
        <div class="alert alert-success my-5 flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                <path d="M0 0h24v24H0z" fill="none" />
                <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m4 12l6 6L20 6" />
            </svg>
            <p><?php echo old('mailSent') ?></p>
        </div>
    <?php endif ?>
    <div class="flex items-center gap-x-3">
        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24">
            <path d="M0 0h24v24H0z" fill="none" />
            <g fill="none">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.75 3.03v1.98c0 1.85 0 2.77.57 3.34c.57.58 1.5.58 3.34.58h1.98" />
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.98 17.8a9.17 9.17 0 1 0 7.1-14.97c-5.06 0-7.4 4.03-8.45 5.46" />
                <circle cx="12" cy="12" r="9.25" fill="currentColor" opacity=".2" />
            </g>
        </svg>

        <div>
            <h2>Restaura tu contraseña.</h2>
            <p>Ingresa el correo electrónico de una cuenta existente y nos encargaremos del resto.</p>
        </div>
    </div>
    <form action="/account/restorePassword" method="post">
        <fieldset class="fieldset">
            <legend for="name" class="fieldset-legend">Correo electrónico</legend>
            <input type="text" class="input" name="email" placeholder="El correo de la cuenta a restablecer.">
            <p class="label text-error"><?php echo error("email") ?></p>
        </fieldset>
        <input type="submit" value="Identificar cuenta." class="btn btn-warning">
    </form>
</main>