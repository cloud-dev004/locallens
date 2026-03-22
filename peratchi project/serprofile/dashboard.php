<?php 
        session_start();
        // $cust=$_SESSION['serproid'];
        $cust=2;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        #orderchart{
            width:800px;
            height:500px;
           
        }
    </style>
</head>
<body><input type="hidden" value="<?php echo $cust;?>" id="cust_id"/>
    <canvas id="orderchart"></canvas>
    <script>
    var cust=document.getElementById('cust_id').value;
        const data={
                
                custid:cust,
          };
            fetch('../apis/piechart.php',{
                    method:'POST',
                    headers:{'Content-Type':'application/json'},
                    body:JSON.stringify(data)
             })
            .then(response=>response.json())
            .then(data=>{
                if(data.error)
                {
                    console.error("error in fetch data");
                    return;
                }
                
                const canvas=document.getElementById('orderchart');
                
                const ctx=canvas.getContext('2d');

               const total=data.count.reduce((sum,count)=>sum+count);
                var startAngle=0;

                for(let i=0;i<data.label.length;i++)
                {
                  
                    const percentage=data.count[i]/total; 
                    
                    const angle=2*Math.PI*percentage;
                   
                    ctx.beginPath();
                  
                    ctx.moveTo(canvas.width/2,canvas.height/2);
                   
                    ctx.arc(canvas.width/2,canvas.height/2,Math.min(canvas.width,canvas.height)/2,startAngle,startAngle+angle);
                   
                    ctx.lineTo(canvas.width/2,canvas.height/2);
                    
                    ctx.fillStyle=getColor(i);
                    
                    ctx.fill();
                 
                    const midAngle=startAngle+angle/2;
                    const x=canvas.width/2+Math.cos(midAngle)*Math.min(canvas.width,canvas.height)/3;
                  
                    ctx.fillStyle="black";
                    ctx.font='12px Arial';
                    ctx.textAlign='center';
                    ctx.textBaseline='middle';
                    ctx.border='2px';
                    console.log("inside for loop");
                    // ctx.fillText(data.label[i]);
                    // console.log(startAngle);
                    startAngle=startAngle+angle;
                    console.log("inside for loop");
                 
                    
                   
                }
            })
            .catch(()=>{});
            function getColor(index)
            {
                const color=['#34983b','#e74c3c','#2ecc71','#f39c12','#9b59b8'];
                return color[index];
            }
    </script>
   
</body>
</html>