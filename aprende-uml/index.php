<?php include ("cabecera.php"); ?>
<link rel="stylesheet" href="adminuml.css">

<style>

    .jumbotron {
        background-color:#ffffff;
        text-align: center;
    }

    .jumbotron h1 {
        color: #000;
        font-weight: bold;
    }

    .container {
        text-align: justify;
    }

    .jumbotron p {
        text-align: justify;
        color: #000;
        opacity: 0;
        animation: fade-in 2s forwards;
    }

    .btn-primary,
    .btn-secondary {
        background-color: #4CAF50;
        border-color: #4CAF50;
        color: #fff;
        opacity: 0;
        animation: fade-in 2s forwards;
    }

    .btn-primary:hover,
    .btn-secondary:hover {
        background-color: #45A448;
        border-color: #45A448;
    }

    @keyframes fade-in {
        0% {
            opacity: 0;
        }
        100% {
            opacity: 1;
        }
    }
</style>

<br>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="jumbotron">
                <h1 class="display-3">Bienvenidos a AprendeUML</h1>
                <p><?php echo '<strong>Presentación:</strong>
                Bienvenidos a AprendeUML, tu portal educativo dedicado al Lenguaje de Modelado Unificado (UML). En AprendeUML, nos enorgullece ofrecer una plataforma única y enriquecedora para aprender, comprender y dominar UML. Con una amplia gama de recursos, tutoriales, estamos aquí para ayudarte a navegar por el emocionante mundo de la modelización y el diseño de sistemas de software. Únete a nosotros en este emocionante viaje educativo y prepárate para potenciar tus habilidades en UML.'; ?></p>
                <p><?php echo '<strong>Visión:</strong>
                Nuestra visión en AprendeUML es convertirnos en el portal educativo líder para UML, un lugar donde estudiantes, profesionales y entusiastas de la tecnología puedan adquirir un profundo entendimiento de esta poderosa herramienta de modelado. Queremos ser reconocidos por proporcionar contenido de alta calidad, recursos interactivos y una comunidad activa de aprendices. Aspiramos a ser la primera opción para aquellos que desean aprovechar al máximo UML en sus proyectos y carreras.'; ?></p>
                <p><?php echo '<strong>Misión:</strong>
                La misión de AprendeUML es brindar educación accesible y de calidad sobre UML a nivel global. Nos esforzamos por ofrecer:
                - Ejemplos prácticos que demuestran la aplicación de UML en el mundo real.
                - Recursos para impulsar carreras y proyectos exitosos.'; ?></p>
                <p><?php echo '<strong>Slogan:</strong>
                "Construye el Futuro con AprendeUML Tu Portal para Dominar UML"'; ?></p>
                <a class="btn btn-primary" href="librospublicados.php" role="button">Libros</a>
                <a class="btn btn-secondary" href="blogspublicados.php" role="button">Blog's</a>
            </div>
        </div>
    </div>
</div>

<?php include ("pie.php"); ?>