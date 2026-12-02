<main>
    <div class="bg-black py-4">
        <h1 class="container text-center text-light"> Su Diagnóstico </h1>
        <p class="container text-center px-5 py-3 text-light">
            Usted ha obtenido el siguiente puntaje:
        </p>
        <?php if( $puntaje >= 80 ): ?>
            <h2 class="text-success"> <?php echo $puntaje; ?> % </h2>
            <!-- <p class="container text-center px-5 py-3 text-light"> Excelente! Usted tiene un gran potencial para emprender y alcanzar el éxito en su negocio. </p> -->
        <?php elseif($puntaje >= 60): ?>
            <h2 class="text-info"> <?php echo $puntaje; ?> % </h2>
            <!-- <p class="container text-center px-5 py-3 text-light"> Muy bien! Usted tiene un buen potencial para emprender, pero aún hay áreas que puede mejorar. </p> -->
        <?php elseif($puntaje >= 40): ?>
            <h2 class="text-warning"> <?php echo $puntaje; ?> % </h2>
            <!-- <p class="container text-center px-5 py-3 text-light"> Bien! Usted tiene un potencial moderado para emprender, pero hay áreas importantes que debe trabajar. </p> -->
        <?php else: ?>
            <h2 class="text-danger"> <?php echo $puntaje; ?> % </h2>
            <!-- <p class="container text-center px-5 py-3 text-light"> Necesita mejorar! Usted tiene un bajo potencial para emprender, y es importante que trabaje en sus habilidades y conocimientos antes de iniciar un negocio. </p> -->
        <?php endif; ?>
        <div class="container d-flex justify-content-center">
            <a href="/cuestionario" class="boton-amarillo my-3"> Volver </a>
        </div>
    </div>
</main>