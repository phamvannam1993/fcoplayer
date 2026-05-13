<html lang="en">
<?php $this->load->view('includes/head_v2')?>
<body style="background-color: #000">
<?php $this->load->view('includes/header_v2')?>

<!-- Main -->
<main style="display: flex; flex-direction: column; align-items: center">
   
</main>
<!-- End Main -->

<!-- Smooth Scroll Script -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const backToTopLink = document.querySelector(".back-to-top-link");

        if (backToTopLink) {
            backToTopLink.addEventListener("click", function (e) {
                e.preventDefault();

                window.scrollTo({
                    top: 0,
                    behavior: "smooth", // Cuộn mượt lên
                });
            });
        }
    });
</script>
</body>
</html>