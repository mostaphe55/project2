<?php
// soo qabo connection 
include('../config/Constant.php');

//  Tani waxay baabi'isaa dhammaan xogta session-ka ee user-ka, sida haddii uu ka baxay (logout) system-ka.
session_destroy();

// ku celi login page 
header('location:' . SITEURL . 'admin/login.php')
    ?>