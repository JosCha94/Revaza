<?php
wp_footer();
?>
<?php
$logo = get_field('logo', 139);
$correo = get_field('correo', 139);
$telefono = get_field('telefono', 139);
$direccion = get_field('direccion', 139);
$linkedin = get_field('link_linkedin', 139);
$facebook = get_field('link_facebbok', 139);

?>
<div class="footer container-main">
    <img class="logo-footer" src="<?php echo $logo['url'] ?>" alt="">
    <!-- <div class="out-footer">
        <div class="into-footer">
        <a href="<?php echo get_home_url(); ?>/nosotros">NOSOTROS</a>
        <a href="<?php echo get_home_url(); ?>/empresas">EMPRESAS</a>
        <a href="<?php echo get_home_url(); ?>/gobierno-corporativo">GOBIERNO CORPORATIVO</a>
        <a href="<?php echo get_home_url(); ?>/contacto">CONTACTO</a>
        </div>
    </div> -->
    <div class="out-footer out-footer-2">
        <div class="into-footer-2">
        <a href="<?php echo get_home_url(); ?>/trabaja-con-nosotros">Trabaja con nosotros</a>
        <a href="<?php echo get_home_url(); ?>/politica-de-privacidad">Política de privacidad</a>
        </div>
    </div>
    <div class="footer-info">
        <div class="row-links">
            <?php if($linkedin): ?>
                <a target="_blank" href="<?php echo $linkedin; ?>">
                    <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M2 0C0.895431 0 0 0.895431 0 2V38C0 39.1046 0.895431 40 2 40H38C39.1046 40 40 39.1046 40 38V2C40 0.895431 39.1046 0 38 0H2ZM34.2182 22.625V34.2188H28.115V23.4344C28.115 22.6222 27.7924 21.8432 27.2181 21.2689C26.6437 20.6946 25.8648 20.3719 25.0525 20.3719C23.3682 20.3719 22.0119 21.75 22.0119 23.4344V34.2188H15.9088V15.9094H22.0119V18.3375C23.0619 16.6313 25.2275 15.4938 27.0869 15.4938C28.9782 15.4938 30.7921 16.2451 32.1295 17.5825C33.4668 18.9198 34.2182 20.7337 34.2182 22.625ZM11.398 11.3986C10.7088 12.0878 9.77409 12.475 8.79941 12.475C6.76504 12.475 5.10254 10.8344 5.10254 8.80002C5.10254 7.81955 5.49203 6.87924 6.18533 6.18594C6.87863 5.49264 7.81894 5.10315 8.79941 5.10315C10.8338 5.10315 12.4744 6.76565 12.4744 8.80002C12.4744 9.7747 12.0872 10.7094 11.398 11.3986ZM11.84 15.9094V34.2188H5.78066V15.9094H11.84Z" fill="white"/>
                    </svg>
                </a>
            <?php endif; ?>

            <?php if($facebook): ?>
                <a target="_blank"  href="<?php echo $facebook; ?> ">
                    <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M27.45 40V24.51H32.65L33.428 18.474H27.448V14.62C27.448 12.872 27.934 11.68 30.442 11.68H33.638V6.28C32.0902 6.11529 30.5345 6.03517 28.978 6.04C24.37 6.04 21.216 8.854 21.216 14.02V18.474H16V24.51H21.214V40H2.208C0.988 40 0 39.012 0 37.792V2.208C0 0.988 0.988 0 2.208 0H37.792C39.012 0 40 0.988 40 2.208V37.792C40 39.012 39.012 40 37.792 40H27.45Z" fill="white"/>
                    </svg>
                </a>
            <?php endif; ?>
        </div>
        <?php if($correo): ?>
            <p><?= $correo?></p>
        <?php endif; ?>

        <?php if($telefono): ?>
        <p><?= $telefono?></p>
        <?php endif; ?>

        <?php if($direccion): ?>
        <p><?= $direccion?></p>
        <?php endif; ?>
    </div>
</div>