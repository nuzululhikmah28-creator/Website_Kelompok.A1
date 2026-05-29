<?php
$hasil = "";
$warna = "";
$penjelasan = "";
$icon = "";
$skor = 0;
$total = 10;

if(isset($_POST['cek'])){
    $jawaban = $_POST['jawaban'];
    foreach($jawaban as $j){ $skor += intval($j); }

    if($skor <= 4){
        $hasil     = "Risiko Rendah";
        $warna     = "green";
        $icon      = "fa-circle-check";
        $penjelasan = [
            "Kondisi jaringan tubuh setelah aktivitas atau benturan masih tergolong baik dan tidak menunjukkan tanda cedera akut yang serius.",
            ["Lakukan pemanasan sebelum aktivitas fisik",
             "Rutin peregangan untuk menjaga fleksibilitas otot",
             "Jaga postur tubuh saat bergerak",
             "Hindari gerakan ekstrem atau berlebihan",
             "Cukupi istirahat agar tubuh tetap stabil"]
        ];
    } elseif($skor <= 8){
        $hasil     = "Risiko Sedang";
        $warna     = "yellow";
        $icon      = "fa-triangle-exclamation";
        $penjelasan = [
            "Terdapat tanda awal cedera akut pada otot, sendi, atau jaringan tubuh yang dapat memengaruhi kenyamanan dan pergerakan.",
            ["Kurangi aktivitas fisik yang berat",
             "Hindari gerakan mendadak atau berlebihan",
             "Istirahatkan bagian tubuh yang nyeri",
             "Gunakan kompres dingin 15–20 menit",
             "Hindari aktivitas yang memperparah rasa sakit"]
        ];
    } else {
        $hasil     = "Risiko Tinggi";
        $warna     = "red";
        $icon      = "fa-circle-xmark";
        $penjelasan = [
            "Terdapat kemungkinan cedera akut yang cukup serius pada otot, sendi, atau jaringan tubuh dan dapat mengganggu aktivitas sehari-hari.",
            ["Segera hentikan semua aktivitas fisik berat",
             "Lakukan pemeriksaan medis secepatnya",
             "Gunakan kompres dingin pada area cedera",
             "Hindari memijat atau menekan area yang sakit",
             "Batasi gerakan agar cedera tidak semakin parah",
             "Istirahat total pada bagian tubuh yang terdampak"]
        ];
    }
}

$soal = [
    ["Apakah mengalami nyeri mendadak setelah jatuh atau benturan?",   ["Tidak","Sedikit Nyeri","Sangat Nyeri"]],
    ["Apakah bagian tubuh yang cedera mengalami bengkak?",             ["Tidak Ada","Sedikit Bengkak","Bengkak Parah"]],
    ["Apakah sulit menggerakkan bagian tubuh yang cedera?",            ["Tidak Sulit","Sedikit Sulit","Sangat Sulit"]],
    ["Apakah muncul memar setelah cedera terjadi?",                    ["Tidak","Sedikit Memar","Memar Parah"]],
    ["Apakah cedera mengganggu aktivitas sehari-hari?",                ["Tidak Mengganggu","Sedikit Mengganggu","Sangat Mengganggu"]],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Skrining Cedera Akut — GerakSehat</title>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root{
  --blue:#0f4c81; --blue-lt:#1a6bb5; --blue-pale:#eef5fb;
  --green:#27ae60; --green-pale:#e8f8ef;
  --yellow:#d4a017; --yellow-pale:#fff9e6;
  --red:#e74c3c; --red-pale:#fdecea;
  --ink:#17324d; --muted:#5f7084; --line:#dbe7f3; --bg:#f2f6fc;
  --radius:18px;
}
*{box-sizing:border-box;margin:0;padding:0;}
html,body{background:var(--bg);font-family:'DM Sans',sans-serif;color:var(--ink);}
.wrap{max-width:680px;margin:0 auto;padding:28px 18px 60px;}

/* HEADER */
.kalk-header{
  background:linear-gradient(135deg,#0a2f54,var(--blue-lt));
  border-radius:var(--radius);
  padding:28px 28px 22px;
  color:#fff; margin-bottom:22px;
  position:relative;overflow:hidden;
}
.kalk-header::before{
  content:'';position:absolute;right:-30px;top:-30px;
  width:160px;height:160px;border-radius:50%;
  background:rgba(255,255,255,.07);
}
.kalk-badge{
  display:inline-flex;align-items:center;gap:7px;
  background:rgba(255,255,255,.15);
  border:1px solid rgba(255,255,255,.25);
  border-radius:100px;padding:4px 14px;
  font-size:12px;font-weight:600;font-family:'Sora',sans-serif;
  margin-bottom:12px;
}
.kalk-header h1{font-family:'Sora',sans-serif;font-size:22px;font-weight:800;margin-bottom:6px;}
.kalk-header p{font-size:13px;opacity:.8;line-height:1.6;}

/* PROGRESS */
.prog-wrap{margin-bottom:22px;}
.prog-label{display:flex;justify-content:space-between;font-size:13px;color:var(--muted);margin-bottom:6px;}
.prog-bar-bg{height:6px;background:var(--line);border-radius:100px;overflow:hidden;}
.prog-bar-fill{height:100%;background:var(--blue-lt);border-radius:100px;transition:width .4s ease;width:0%;}

/* SOAL CARD */
.soal-card{
  background:#fff;border:1.5px solid var(--line);
  border-radius:var(--radius);padding:20px 22px;
  margin-bottom:14px;transition:border-color .2s,box-shadow .2s;
}
.soal-card.answered{border-color:var(--blue-lt);box-shadow:0 4px 16px rgba(15,76,129,.1);}
.soal-num{
  display:inline-flex;align-items:center;justify-content:center;
  width:26px;height:26px;border-radius:8px;
  background:var(--blue-pale);color:var(--blue);
  font-size:11px;font-weight:700;font-family:'Sora',sans-serif;
  margin-bottom:10px;
}
.soal-q{font-size:14px;font-weight:600;color:var(--ink);margin-bottom:14px;line-height:1.5;}
.opts{display:flex;flex-direction:column;gap:8px;}
.opt-label{
  display:flex;align-items:center;gap:12px;
  padding:10px 14px;border-radius:12px;
  border:1.5px solid var(--line);
  background:#fafbfc;cursor:pointer;
  font-size:13px;color:var(--ink);
  transition:all .2s;
}
.opt-label:hover{border-color:var(--blue-lt);background:var(--blue-pale);}
.opt-label input[type=radio]{display:none;}
.opt-label.selected{border-color:var(--blue);background:var(--blue-pale);color:var(--blue);font-weight:600;}
.opt-circle{
  width:20px;height:20px;border-radius:50%;
  border:2px solid var(--line);flex-shrink:0;
  display:flex;align-items:center;justify-content:center;
  transition:all .2s;
}
.opt-label.selected .opt-circle{border-color:var(--blue);background:var(--blue);}
.opt-circle::after{content:'';width:8px;height:8px;border-radius:50%;background:#fff;opacity:0;transition:.2s;}
.opt-label.selected .opt-circle::after{opacity:1;}

/* SUBMIT BTN */
.submit-wrap{margin-top:6px;}
.btn-submit{
  width:100%;padding:15px;border:none;border-radius:14px;
  background:var(--blue);color:#fff;
  font-size:15px;font-weight:700;font-family:'Sora',sans-serif;
  cursor:pointer;transition:.25s;
  display:flex;align-items:center;justify-content:center;gap:10px;
}
.btn-submit:hover{background:var(--blue-lt);transform:translateY(-2px);box-shadow:0 8px 24px rgba(15,76,129,.2);}
.btn-submit:disabled{opacity:.5;cursor:not-allowed;transform:none;}

/* HASIL */
.hasil-wrap{
  margin-top:22px;border-radius:var(--radius);
  overflow:hidden;animation:fadeUp .4s ease;
}
@keyframes fadeUp{from{opacity:0;transform:translateY(16px);}to{opacity:1;transform:translateY(0);}}

.hasil-header{padding:24px 26px;color:#fff;text-align:center;}
.hasil-header .hasil-icon{font-size:38px;margin-bottom:10px;}
.hasil-header h2{font-family:'Sora',sans-serif;font-size:22px;font-weight:800;margin-bottom:4px;}
.hasil-header .skor-badge{
  display:inline-block;
  background:rgba(255,255,255,.2);
  border-radius:100px;padding:4px 16px;
  font-size:13px;font-weight:600;margin-top:6px;
}

.hasil-body{background:#fff;border:1.5px solid var(--line);border-top:none;padding:22px 24px;}
.hasil-body p{font-size:14px;color:var(--muted);line-height:1.7;margin-bottom:14px;}
.saran-title{font-family:'Sora',sans-serif;font-size:13px;font-weight:700;color:var(--ink);text-transform:uppercase;letter-spacing:.8px;margin-bottom:10px;}
.saran-list{list-style:none;display:grid;gap:8px;}
.saran-list li{
  display:flex;align-items:flex-start;gap:10px;
  padding:10px 12px;border-radius:12px;
  background:var(--blue-pale);font-size:13px;color:var(--ink);line-height:1.5;
}
.saran-list li i{color:var(--blue);margin-top:2px;flex-shrink:0;}

.hasil-wrap.green .hasil-header{background:linear-gradient(135deg,#1a7a46,var(--green));}
.hasil-wrap.green .saran-list li{background:var(--green-pale);}
.hasil-wrap.green .saran-list li i{color:var(--green);}
.hasil-wrap.yellow .hasil-header{background:linear-gradient(135deg,#a07010,#e8b824);}
.hasil-wrap.yellow .saran-list li{background:var(--yellow-pale);}
.hasil-wrap.yellow .saran-list li i{color:var(--yellow);}
.hasil-wrap.red .hasil-header{background:linear-gradient(135deg,#991f1f,var(--red));}
.hasil-wrap.red .saran-list li{background:var(--red-pale);}
.hasil-wrap.red .saran-list li i{color:var(--red);}

.meter-wrap{margin:16px 0 4px;}
.meter-label{font-size:12px;color:var(--muted);display:flex;justify-content:space-between;margin-bottom:5px;}
.meter-bg{height:10px;background:var(--line);border-radius:100px;overflow:hidden;}
.meter-fill{height:100%;border-radius:100px;transition:width 1s ease;}
.green  .meter-fill{background:var(--green);}
.yellow .meter-fill{background:#e8b824;}
.red    .meter-fill{background:var(--red);}

.notice{margin-top:16px;padding:12px 14px;border-radius:12px;background:#fff9e6;border:1px solid #f5c842;font-size:12px;color:#694b00;line-height:1.65;}
</style>
</head>
<body>
<div class="wrap">

  <div class="kalk-header">
    <div class="kalk-badge"><i class="fas fa-shield-halved"></i> GerakSehat Skrining</div>
    <h1>Skrining Cedera Akut (Trauma)</h1>
    <p>Jawab 5 pertanyaan berikut sesuai kondisi tubuh yang sedang dirasakan untuk mengetahui tingkat risiko cedera Anda.</p>
  </div>

  <div class="prog-wrap">
    <div class="prog-label">
      <span>Progres pengisian</span>
      <span id="prog-count">0 / <?= count($soal) ?> dijawab</span>
    </div>
    <div class="prog-bar-bg"><div class="prog-bar-fill" id="prog-fill"></div></div>
  </div>

  <form method="POST" id="form-skrining">
    <?php foreach($soal as $i => $s): ?>
    <div class="soal-card" id="card-<?= $i ?>">
      <div class="soal-num"><?= $i+1 ?></div>
      <p class="soal-q"><?= $s[0] ?></p>
      <div class="opts">
        <?php foreach($s[1] as $v => $label): ?>
        <label class="opt-label <?= (isset($_POST['jawaban'][$i]) && $_POST['jawaban'][$i]==$v) ? 'selected' : '' ?>">
          <input type="radio" name="jawaban[<?= $i ?>]" value="<?= $v ?>" <?= (isset($_POST['jawaban'][$i]) && $_POST['jawaban'][$i]==$v) ? 'checked' : '' ?> required>
          <span class="opt-circle"></span>
          <?= $label ?>
        </label>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endforeach; ?>

    <div class="submit-wrap">
      <button type="submit" name="cek" class="btn-submit" id="btn-submit">
        <i class="fas fa-magnifying-glass-chart"></i> Cek Hasil Skrining
      </button>
    </div>
  </form>

  <?php if($hasil != ""): ?>
  <?php $pct = round(($skor/$total)*100); ?>
  <div class="hasil-wrap <?= $warna ?>">
    <div class="hasil-header">
      <div class="hasil-icon"><i class="fas <?= $icon ?>"></i></div>
      <h2><?= $hasil ?></h2>
      <div class="skor-badge">Skor Anda: <?= $skor ?> / <?= $total ?></div>
    </div>
    <div class="hasil-body">
      <p><?= $penjelasan[0] ?></p>
      <div class="meter-wrap">
        <div class="meter-label"><span>Tingkat Risiko</span><span><?= $pct ?>%</span></div>
        <div class="meter-bg"><div class="meter-fill" style="width:<?= $pct ?>%"></div></div>
      </div>
      <div class="saran-title" style="margin-top:18px;"><i class="fas fa-list-check" style="margin-right:6px;"></i> Rekomendasi</div>
      <ul class="saran-list">
        <?php foreach($penjelasan[1] as $s): ?>
        <li><i class="fas fa-arrow-right"></i> <?= $s ?></li>
        <?php endforeach; ?>
      </ul>
      <div class="notice"><i class="fas fa-circle-info" style="margin-right:6px;"></i> Informasi ini bersifat edukatif dan tidak menggantikan diagnosis dokter. Segera periksa ke tenaga medis jika keluhan tidak membaik.</div>
    </div>
  </div>
  <?php endif; ?>

</div>
<script>
var total = <?= count($soal) ?>;
function updateProg(){
  var done=0;
  for(var i=0;i<total;i++){
    if(document.querySelector('input[name="jawaban['+i+']"]:checked')) done++;
    var card=document.getElementById('card-'+i);
    if(document.querySelector('input[name="jawaban['+i+']"]:checked')) card.classList.add('answered');
    else card.classList.remove('answered');
  }
  document.getElementById('prog-count').textContent=done+' / '+total+' dijawab';
  document.getElementById('prog-fill').style.width=((done/total)*100)+'%';
}
document.querySelectorAll('.opt-label input[type=radio]').forEach(function(r){
  r.addEventListener('change',function(){
    var name=this.name;
    document.querySelectorAll('input[name="'+name+'"]').forEach(function(x){
      x.closest('.opt-label').classList.remove('selected');
    });
    this.closest('.opt-label').classList.add('selected');
    updateProg();
  });
});
updateProg();
<?php if($hasil!=""): ?>
document.getElementById('prog-fill').style.width='100%';
document.getElementById('prog-count').textContent='<?= count($soal) ?> / <?= count($soal) ?> dijawab';
setTimeout(function(){
  document.querySelector('.hasil-wrap').scrollIntoView({behavior:'smooth',block:'start'});
},200);
<?php endif; ?>
</script>
</body>
</html>