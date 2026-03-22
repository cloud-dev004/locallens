<?php
$input="mani";
$password=password_hash($input,PASSWORD_DEFAULT);
echo"the hassed password is :$password";
