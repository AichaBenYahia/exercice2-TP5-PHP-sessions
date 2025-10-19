<?php
session_start();
if(!isset($_SESSION['log']) ){
    header("Location: login.php?etat=1");//o continue l'état : selon l'etat il met un message alert (y3ni n7otou 3lech rja3na mm login ) fama 3 états
    exit;
}
if($_SESSION['log'] !='User' ){
    header("location: login.php?etat=2");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php include('header.php'); ?>
</head>
<body>
    <?php include('navbar.php'); ?>

    <h1>Page2: espace user</h1>
    <h2>Bienvenue <?= $_SESSION['log'] ?></h2>
    <p>Information confidentielle de la page secrète 2 (User)</p>
   
    Lorem ipsum dolor sit, amet consectetur adipisicing elit. Minima consequuntur dolor laudantium tempore corrupti aperiam aliquam ipsa odit laboriosam nostrum eligendi nemo aliquid, officia, exercitationem non alias. Impedit, repudiandae culpa.
    Est incidunt fuga praesentium consequatur natus tempora quam nihil asperiores neque pariatur, alias eos optio eius et omnis. Dolorem, cumque? Obcaecati et magnam maiores delectus laudantium debitis quod ad ratione?
    Odio illum sunt, quis aliquid aliquam aperiam assumenda rerum, minima fuga quod in voluptatem harum dolores, praesentium beatae error voluptas iure architecto vero! Fuga, et rem tenetur aut natus debitis?
    Reprehenderit animi, minima magnam debitis aspernatur vero voluptatem error dignissimos aliquid commodi maxime, dolorem ea fuga dolores consequuntur eos totam omnis hic ab. Doloremque odio, quae magnam expedita quisquam commodi.
    Qui possimus molestiae eum ea nihil ab facilis rem nulla eaque distinctio, aperiam delectus mollitia odit commodi ducimus unde veniam repudiandae vel nisi neque! Iure, at assumenda! Voluptatem, eveniet fuga!
    Ducimus repellat recusandae rem vitae, deserunt veniam autem optio? Totam enim nam sint suscipit, tempore eos tenetur consequuntur quam sed laborum? Officiis quod praesentium itaque est aut ratione placeat error!
    Excepturi itaque veritatis sequi voluptatibus, voluptatum tempora distinctio aspernatur laborum ut hic quibusdam temporibus a natus officia, nihil dolor corrupti, odio ipsa doloremque enim. Perferendis similique quasi eum culpa quia.
    Temporibus, enim labore culpa in asperiores nobis natus eius totam maxime modi id ipsum ipsam harum nemo itaque nostrum delectus, perferendis tempora? Iusto ex harum iste ratione dolor modi expedita.
    Reprehenderit neque quaerat voluptatem temporibus, possimus itaque enim. Illum, nemo! Voluptatum doloremque perspiciatis nemo, dolorem labore veniam harum eveniet quisquam culpa neque corporis qui deserunt rerum numquam provident quo. Veniam.
    Dicta reprehenderit quidem, accusantium ut debitis ratione magnam aspernatur earum soluta fuga repudiandae corrupti incidunt in beatae officiis voluptate quibusdam similique unde. Esse obcaecati delectus corporis aperiam. Iste, cumque harum?
    Eius placeat eligendi nulla minima facere ut inventore incidunt. Facilis, ab amet? Eos ex fugiat, voluptas expedita asperiores sint possimus non aut nisi modi itaque incidunt unde sit nihil natus.
    Atque nostrum magni assumenda, error hic cum facere tempore molestias, molestiae enim sapiente magnam commodi minus nulla velit ut veniam incidunt rerum aperiam consequatur, beatae vitae. Cupiditate voluptatum est in.
    Magni rem deleniti doloremque, a in quas quis molestias animi et, praesentium temporibus. Optio quidem dolorem magnam? Et harum repellat, dolorum veritatis dolor id tempora repellendus quisquam numquam doloribus officia!
    At, minima praesentium, harum id provident doloremque itaque aspernatur neque omnis repudiandae natus hic velit tempore ducimus in! Amet quo neque commodi asperiores expedita dignissimos sint odit doloribus fugiat officia.
    Ab, impedit consequatur aperiam consequuntur nihil porro assumenda nesciunt laborum quos illum, suscipit aliquid molestiae quod recusandae, labore doloremque voluptates eaque tenetur corporis rem autem nostrum quasi dolore repudiandae. Suscipit!
</body>
</html>