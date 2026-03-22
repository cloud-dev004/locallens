<?php
    $conn=mysqli_connect('localhost','root','','locallens');
    $sql="CREATE TABLE serprofeedback(
        feed_id INT PRIMARY KEY AUTO_INCREMENT,
        cust_id INT,
        ser_id INT,
        order_id INT,
        star_rating INT,
        review VARCHAR(255),
        FOREIGN KEY (cust_id) REFERENCES customer(cus_id),
        FOREIGN KEY (ser_id) REFERENCES ser_pro(ser_id),
        FOREIGN KEY (order_id) REFERENCES orders(orderid)
        )";
    if(mysqli_query($conn,$sql))
    {
        echo"table created successfully";
    }
    else{
        echo"table not created";
    }
?>