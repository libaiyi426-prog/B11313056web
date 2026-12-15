<html>
<body bgcolor=pink text=brown>
<marquee><h1>李柏逸拍賣會場</h1></marquee>

<form action="" method="post">
    <p>一、拍賣品<br>
        RM (2480元) <input type=checkbox name='RM' value=1>
        <img src=RM.jpg width=250>
        A星 (2100元) <input type=checkbox name='A星' value=1>
        <img src=A星.jpg width=250>
    <p>二、附件:吊飾 (350元) <img src=吊飾1.jpg width=150><br>
        <input type=radio name="吊飾1" value="0" <label>0</label>
        <input type=radio name="吊飾1" value="1" <label>1</label>
        <input type=radio name="吊飾1" value="2" <label>2</label>
        <input type=radio name="吊飾1" value="3" <label>3</label>
        <input type=radio name="吊飾1" value="4" <label>4</label>
        <p> <input type="submit" value="點我送出">
</form>

</body>
</html>

<?php
    error_reporting(0);
    $RM = $_POST['RM'];
    $A星 = $_POST['A星'];
    $吊飾1 = $_POST['吊飾1'];
    $sum = 0;
    if($RM)   {echo " 您買了一個RM包包，恭喜! 恭喜!";   $sum += 2480;}
    if($A星)  {echo " 您買了一個A星包包，恭喜! 恭喜!";  $sum += 2100;}
    if($吊飾1){echo " 您買了 $吊飾1 個吊飾，恭喜!";     $sum += $吊飾1*350;}
    if($RM || $A星) echo "總價= $sum ,從您的帳戶扣除，謝謝光臨";
    else echo "最少要買一個包包喔";
?>