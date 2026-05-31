<?php
/**
 * MoxenHost - Tek Dosya Otomasyon Sistemi
 * Plan Adı: Free Hosting (Ayrı yazıldı)
 */

// --- API YAPILANDIRMASI ---
$api_ip   = '198.251.88.119';
$api_user = 'V2uGr3QHrhk7xs1LlwXE1khnvuJJ5j0XniSgMKTRYvNHlxaq0JMzOWv1nDoVjllFMFl9xVntxWVcDoanx7iXZqvnD7iEEWO8cpM4mSfsVMzezVMq6imngOvV4uJOE65UFv5V30xEXZoctXFMFMyuXUqkVGvoCoXz0dabXOGIVgTESTd3HpnEuzVWOALjvC5QUOqd1zek9FTgkYA8oI2YEu5os9lpsIaNSbzN53oO5FKgn8xAwOLUy8TTVRSurTd';
$api_pass = 'TghZvur9lxp8lfJST49NY7kOwPZUA1Qss4HM46uyHOzawKrR3NvYZoGknB0da8MYk6VMbs6XFhv0OPbygT2rYrqTnRXaoMlEcnGye9ITDC0nXzhlpRjwcVDXSD8tme8cgf9ShvDNwePiYh1FXhvyrOo52Q8HLxySZlIwol6nkR0ruJWe56balFKNPUTCXMrlgyzeasHNAbjWt64cfFcXLkwJihzySllpY1XjvOI7elfpegC0GeY0V2l2eQu3wc';

// Sizin istediğiniz paket ismi
$plan_name = 'Free Hosting'; 

$result_html = "";

// --- FORM İŞLEME ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Input temizliği
    $user = preg_replace("/[^A-Za-z0-9]/", "", $_POST['user']);
    $pass = $_POST['pass'];
    $mail = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $sub  = preg_replace("/[^A-Za-z0-9]/", "", $_POST['subdomain']);
    $full_domain = $sub . ".moxenhost.com.tr";

    // XML-API Sorgu URL'si (Plan adı urlencode ile güvenli hale getirildi)
    $api_url = "https://" . $api_ip . ":2087/xml-api/createacct?" . http_build_query([
        'username' => $user,
        'password' => $pass,
        'domain'   => $full_domain,
        'plan'     => $plan_name, // "Free Hosting" olarak gidecek
        'contactemail' => $mail
    ]);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_USERPWD, $api_user . ":" . $api_pass);
    
    $response = curl_exec($ch);
    $xml = simplexml_load_string($response);
    curl_close($ch);

    if ($xml && $xml->result->status == 1) {
        $vuser = $xml->result->options->user;
        $result_html = "
        <div class='success-box'>
            <h3>✅ Başarılı!</h3>
            <p>Hosting hesabınız oluşturuldu.</p>
            <ul>
                <li><strong>Domain:</strong> $full_domain</li>
                <li><strong>Panel Kullanıcı:</strong> $vuser</li>
                <li><strong>Şifre:</strong> $pass</li>
            </ul>
            <a href='http://cpanel.moxenhost.com.tr' class='btn-panel'>cPanel'e Giriş Yap</a>
        </div>";
    } else {
        $error_msg = $xml->result->statusmsg ?? "Bağlantı kurulamadı, API bilgilerini kontrol edin.";
        $result_html = "<div class='error-box'><strong>Hata:</strong> $error_msg</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>MoxenHost | Otomatik Hosting</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .container { background: #fff; width: 100%; max-width: 420px; padding: 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        h2 { text-align: center; color: #1a73e8; margin-top: 0; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: 600; color: #444; font-size: 14px; }
        input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        .domain-row { display: flex; }
        .domain-row input { border-top-right-radius: 0; border-bottom-right-radius: 0; }
        .domain-row span { background: #e9ecef; padding: 10px; border: 1px solid #ddd; border-left: 0; border-top-right-radius: 6px; border-bottom-right-radius: 6px; font-size: 13px; color: #666; }
        .btn-submit { width: 100%; padding: 12px; background: #1a73e8; border: none; color: white; font-weight: bold; border-radius: 6px; cursor: pointer; margin-top: 10px; }
        .btn-submit:hover { background: #1557b0; }
        .success-box { background: #e6f4ea; color: #1e7e34; padding: 15px; border-radius: 8px; border: 1px solid #c3e6cb; margin-bottom: 20px; }
        .error-box { background: #fce8e6; color: #c5221f; padding: 15px; border-radius: 8px; border: 1px solid #fad2cf; margin-bottom: 20px; }
        .btn-panel { display: inline-block; margin-top: 10px; padding: 8px 15px; background: #34a853; color: white; text-decoration: none; border-radius: 4px; font-size: 14px; }
        ul { padding-left: 20px; font-size: 14px; }
    </style>
</head>
<body>

<div class="container">
    <h2>MoxenHost</h2>
    <p style="text-align: center; font-size: 13px; color: #777;">Hemen Ücretsiz Hostinginizi Açın</p>
    
    <?php echo $result_html; ?>

    <form method="POST">
        <div class="form-group">
            <label>Kullanıcı Adı</label>
            <input type="text" name="user" maxlength="8" placeholder="Örn: moxen1" required>
        </div>

        <div class="form-group">
            <label>E-posta</label>
            <input type="email" name="email" placeholder="mail@adresiniz.com" required>
        </div>

        <div class="form-group">
            <label>Şifre</label>
            <input type="password" name="pass" placeholder="Şifreniz" required>
        </div>

        <div class="form-group">
            <label>Alt Alan Adı</label>
            <div class="domain-row">
                <input type="text" name="subdomain" placeholder="siteniz" required>
                <span>.moxenhost.com.tr</span>
            </div>
        </div>

        <button type="submit" class="btn-submit">HESABI AKTİVE ET</button>
    </form>
</div>

</body>
</html>
