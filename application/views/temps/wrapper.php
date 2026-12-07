<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css">
    <!-- Main -->
    <link rel="stylesheet" href="<?= base_url() ?>assets/css/style.css">
</head>
<body data-bs-theme="light">
    <?php if($controller == 'app'): ?>
    <div id="app_content">
        <div id="sidebar">
            <!--  -->
        </div>
        <div id="content">
            <div id="navbar">
                <!--  -->
            </div>
            <div id="body">
                <!--  -->
                <?= $body ?>
                <footer>
                    <!--  -->
                </footer>
            </div>
        </div>
    </div>
    <?php endif; ?>
    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>