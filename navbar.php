<?php
if (!isset($_SESSION)) {
    session_start();
}
?>

<nav class="navbar navbar-expand-lg bg-primary navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">
      <?php echo ($_SESSION['log'] == 'Admin') ? 'Espace Admin' : 'Espace Utilisateur'; ?>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarColor01" aria-controls="navbarColor01" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarColor01">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="page1_<?=$_SESSION['log']?>.php">Page 1</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="page2_<?=$_SESSION['log']?>.php">Page 2</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="page3_<?=$_SESSION['log']?>.php">Page 3</a>
        </li>
      </ul>

      <span class="navbar-text text-white me-3">
        👋 Bienvenue, <strong><?= $_SESSION['log'] ?></strong>
      </span>

      <a href="logout.php" class="btn btn-outline-light">Déconnexion</a>
    </div>
  </div>
</nav>
