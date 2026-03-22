echo"<script>alert('Are you sure to logout');</script>";
        session_destroy();
        echo"<script>window.location.href='firstpage.php';</script>";