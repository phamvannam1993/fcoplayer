<head><meta name="google-site-verification" content="QvU3BcNJyjJFR0Qq5p68b2JlU5dkizpgkkYSjK6VqlY" />
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-S3CG396X80"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-S3CG396X80');
</script>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1.0">
    <title><?= (isset($title) && $title != '') ? $title : '' ?></title>
    <meta name="keywords" content="<?= (isset($keywords) && $keywords != '') ? $keywords : 'Nghiền FC Online' ?>">
    <meta name="description" content="<?= (isset($description) && $description != '') ? $description : '' ?>">
    <meta name="csrf-token" content="VyBllmNgYXG10yJYpUvF6E2gPjUfaN0Rf2tWEJcX">
    <meta property="og:title" content="<?= (isset($title) && $title != '') ? $title : '' ?>">
    <meta property="og:description" content="<?= (isset($description) && $description != '') ? $description : '' ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Nghiền FC Online">
    <link rel="icon" type="image/x-icon" href="/assets/images/favicon.png">

    <meta property="og:image:secure_url" content="<?= (isset($meta_image) ? $meta_image.'?=v'.time() :  base_url('assets/images/logo.png?=v'.time())) ?>">
    <meta property="og:image" content="<?= (isset($meta_image) ? $meta_image :  base_url('assets/images/logo.png')) ?>">
    <?php if (isset($index) && $index == 1) { ?>
        <meta name="robots" content="index,follow">
    <?php } else { ?>
        <meta name="robots" content="noodp,noindex,nofollow" />
    <?php } ?>
    <link rel="canonical" href="<?= isset($canonical) ? $canonical : base_url() ?>">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Fjalla+One|Kanit:300,400,500,600,700&amp;subset=thai,vietnamese">
    <link href="https://fonts.googleapis.com/css?family=Roboto+Condensed:300,400,500,700|Roboto:300,400,500,700" rel="stylesheet">
</head>