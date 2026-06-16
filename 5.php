<?php

// CSS Stillari (Tooltip va dizayn uchun)
echo "
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f4f7f6;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 30px;
        min-height: 80vh;
        margin: 0;
    }
    .bino-card {
        background-color: #ffffff;
        border-radius: 15px;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
        padding: 25px;
        width: 320px;
        transition: transform 0.3s ease;
        border-top: 6px solid #3498db;
    }
    .bino-card:hover {
        transform: translateY(-5px);
    }
    .maktab-border { border-top-color: #2ecc71; }
    .mehmonxona-border { border-top-color: #e67e22; }
    
    .bino-card h3 {
        margin-top: 0;
        color: #2c3e50;
        font-size: 22px;
        border-bottom: 2px solid #f1f1f1;
        padding-bottom: 10px;
    }
    .bino-card p {
        margin: 18px 0;
        color: #555;
        font-size: 15px;
    }

    /* TOOLTIP (Sichqoncha olib borilganda chiquvchi oyna) */
    .hover-info {
        position: relative;
        display: inline-block;
        color: #3498db;
        font-weight: bold;
        cursor: pointer;
        border-bottom: 1px dashed #3498db;
        padding: 0 4px;
    }
    
    .hover-info .tooltip-text {
        visibility: hidden;
        width: 220px;
        background-color: #2c3e50;
        color: #fff;
        text-align: center;
        border-radius: 8px;
        padding: 10px;
        position: absolute;
        z-index: 1;
        bottom: 125%;
        left: 50%;
        margin-left: -110px;
        opacity: 0;
        transition: opacity 0.3s, transform 0.3s;
        transform: translateY(10px);
        font-size: 13px;
        font-weight: normal;
        line-height: 1.4;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .hover-info .tooltip-text::after {
        content: '';
        position: absolute;
        top: 100%;
        left: 50%;
        margin-left: -5px;
        border-width: 5px;
        border-style: solid;
        border-color: #2c3e50 transparent transparent transparent;
    }

    .hover-info:hover .tooltip-text {
        visibility: visible;
        opacity: 1;
        transform: translateY(0);
    }
</style>
";

// Ota klass - Abstract qilinishi portfolioda Senior darajani ko'rsatadi
abstract class Bino
{
    public string $manzil;
    public int $qavatlarSoni;

    // Umumiy konstruktor
    public function __construct(string $manzil, int $qavatlarSoni)
    {
        $this->manzil = $manzil;
        $this->qavatlarSoni = $qavatlarSoni;
    }

    // Voris klasslar majburiy realizatsiya qilishi kerak bo'lgan metod
    abstract public function chiqar();
}

// 1-bola klass: Maktab
class Maktab extends Bino
{
    public int $sinflarSoni;

    // Konstruktor orqali ma'lumotlarni qabul qilish
    public function __construct(string $manzil, int $qavatlarSoni, int $sinflarSoni)
    {
        parent::__construct($manzil, $qavatlarSoni); // Otasining konstruktorini chaqirish
        $this->sinflarSoni = $sinflarSoni;
    }

    public function chiqar()
    {
        $qavatlar_info = "";
        for ($i = 1; $i <= $this->qavatlarSoni; $i++) {
            $qavatlar_info .= "$i-qavat: " . ($i == 1 ? "Boshlang'ichlar" : "Yuqori sinflar") . "<br>";
        }

        $sinflar_info = "Sinflar ro'yxati:<br>";
        for ($i = 1; $i <= min($this->sinflarSoni, 5); $i++) {
            $sinflar_info .= "$i-A, $i-B, $i-V<br>";
        }
        $sinflar_info .= "...va boshqa sinflar";

        echo "<div class='bino-card maktab-border'>";
        echo "<h3>🏫 Maktab binosi</h3>";
        echo "<p><strong>Manzil:</strong> " . $this->manzil . "</p>";
        
        echo "<p><strong>Qavatlar soni:</strong> 
                <span class='hover-info'>{$this->qavatlarSoni} ta
                    <span class='tooltip-text'>$qavatlar_info</span>
                </span>
              </p>";
        
        echo "<p><strong>Sinflar soni:</strong> 
                <span class='hover-info'>{$this->sinflarSoni} ta
                    <span class='tooltip-text'>$sinflar_info</span>
                </span>
              </p>";
        echo "</div>";
    }
}

// 2-bola klass: Mehmonxona
class Mehmonxona extends Bino
{
    public int $xonalarSoni;

    public function __construct(string $manzil, int $qavatlarSoni, int $xonalarSoni)
    {
        parent::__construct($manzil, $qavatlarSoni);
        $this->xonalarSoni = $xonalarSoni;
    }

    public function chiqar()
    {
        $qavatlar_info = "";
        for ($i = 1; $i <= $this->qavatlarSoni; $i++) {
            $qavatlar_info .= "$i-qavat: " . ($i == $this->qavatlarSoni ? "Lyuks xonalar" : "Standart xonalar") . "<br>";
        }

        $xonalar_info = "Xonalar raqami:<br>101-110 (1-qavat)<br>201-210 (2-qavat)<br>...va hokazo";

        echo "<div class='bino-card mehmonxona-border'>";
        echo "<h3>🏨 Mehmonxona binosi</h3>";
        echo "<p><strong>Manzil:</strong> " . $this->manzil . "</p>";
        
        echo "<p><strong>Qavatlar soni:</strong> 
                <span class='hover-info'>{$this->qavatlarSoni} ta
                    <span class='tooltip-text'>$qavatlar_info</span>
                </span>
              </p>";
        
        echo "<p><strong>Xonalar soni:</strong> 
                <span class='hover-info'>{$this->xonalarSoni} ta
                    <span class='tooltip-text'>$xonalar_info</span>
                </span>
              </p>";
        echo "</div>";
    }
}

// --- Obyektlarni yangi professional usulda yaratish (Konstruktor orqali) ---

$maktab = new Maktab("Toshkent sh., Chilonzor", 3, 35);
$maktab->chiqar();

$mehmonxona = new Mehmonxona("Samarqand sh., Registon", 5, 120);
$mehmonxona->chiqar();