<?php
include_once 'session_manager.php';
require_login();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tableau de bord - Pharmacie</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="style.css">
<style>
body{background:#f4f7f6;margin:0;font-family:Arial,sans-serif}.main{padding:25px}.dashboard-title{font-weight:700;color:#222}.dashboard-subtitle,.stat-title,.medicine-labels{color:#777}.stat-card,.chart-card,.dashboard-card{height:100%;background:#fff;border-radius:14px;box-shadow:0 3px 12px rgba(0,0,0,.08)}.stat-card{min-height:145px;padding:20px;transition:.2s}.stat-card:hover{transform:translateY(-3px);box-shadow:0 6px 18px rgba(0,0,0,.12)}.stat-top{display:flex;align-items:center}.stat-icon{width:58px;height:58px;flex:0 0 58px;border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:27px;background:#198754}.stat-title,.stat-number{margin:0}.stat-title{font-size:14px}.stat-number{margin-top:4px;color:#222;font-size:28px;font-weight:700}.stat-link{display:block;margin-top:15px;padding-top:10px;border-top:1px solid #eee;text-decoration:none;color:#198754;font-size:14px}.chart-card{padding:20px}.chart-title{margin-bottom:20px;color:#333;font-weight:600}.bar-chart{height:260px;display:flex;align-items:flex-end;justify-content:space-around;padding:15px 10px 0;border-bottom:1px solid #ddd;position:relative}.chart-lines{position:absolute;inset:20px 0 0;display:flex;flex-direction:column;justify-content:space-between;pointer-events:none}.chart-lines span{border-top:1px solid #eee}.bar{width:25px;background:#198754;border-radius:5px 5px 0 0;position:relative;z-index:1}.bar span{position:absolute;bottom:-28px;left:50%;font-size:11px;color:#777;transform:translateX(-50%)}.medicine-chart{height:280px}.medicine-chart svg{width:100%;height:220px;display:block}.medicine-labels,.medicine-values{display:flex;justify-content:space-between;gap:5px;text-align:center;font-size:11px}.medicine-values{margin-top:8px;color:#198754;font-size:12px;font-weight:700}.medicine-labels span,.medicine-values span{flex:1}.dashboard-card{overflow:hidden}.dashboard-card-header{background:#198754;color:#fff;padding:14px 18px;font-weight:600}.dashboard-list{list-style:none;padding:0;margin:0}.dashboard-list li,.quick-link{padding:12px 16px;border-bottom:1px solid #eee;font-size:14px}.dashboard-list li:last-child,.quick-link:last-child{border-bottom:0}.quick-link{display:block;color:#333;text-decoration:none;transition:.2s}.quick-link:hover{background:#f1f8f4;color:#198754;padding-left:20px}@media(max-width:768px){.main{padding:15px}.medicine-labels{font-size:9px}.medicine-values{font-size:10px}}
.stat-card:nth-child(1) .stat-icon{background:#198754}.stat-card:nth-child(2) .stat-icon{background:#0d6efd}.stat-card:nth-child(3) .stat-icon{background:#dc3545}.stat-card:nth-child(4) .stat-icon{background:#ffc107;color:#212529}.stat-card:nth-child(5) .stat-icon{background:#6f42c1}.stat-card:nth-child(6) .stat-icon{background:#20c997}.stat-card:nth-child(7) .stat-icon{background:#fd7e14}.stat-card:nth-child(8) .stat-icon{background:#0dcaf0;color:#212529}
.stat-card:nth-child(1){border-top:4px solid #198754}.stat-card:nth-child(2){border-top:4px solid #0d6efd}.stat-card:nth-child(3){border-top:4px solid #dc3545}.stat-card:nth-child(4){border-top:4px solid #ffc107}.stat-card:nth-child(5){border-top:4px solid #6f42c1}.stat-card:nth-child(6){border-top:4px solid #20c997}.stat-card:nth-child(7){border-top:4px solid #fd7e14}.stat-card:nth-child(8){border-top:4px solid #0dcaf0}
</style>
</head>
<body>
<div class="container-fluid">
<div class="sidebar">
<div class="logo-section"><img src="phar.png" alt="Pharmacie logo" class="sidebar-logo"><h4>PHARMACIE</h4><span>DE TOROKOROBOUGOU</span></div>
<ul class="menu">
<a href="tableaudebord.php" class="active"><i class="bi bi-speedometer2"></i> Tableau de bord</a>
<a href="produits.php"><i class="bi bi-capsule"></i> Produits</a>
<a href="entrees.php"><i class="bi bi-arrow-down"></i> Entrées</a>
<a href="sorties.php"><i class="bi bi-arrow-up"></i> Sorties</a>
<a href="inventaire.php"><i class="bi bi-card-checklist"></i> Inventaire</a>
<a href="fournisseurs.php"><i class="bi bi-people"></i> Fournisseurs</a>
<a href="facturation.php"><i class="bi bi-cart"></i> Facturation</a>
<?php if (is_admin()): ?><a href="utilisateurs.php"><i class="bi bi-person"></i> Utilisateurs</a><?php endif; ?>
</ul>
<a href="logout.php" class="btn btn-primary w-80 logout-btn"><i class="bi bi-box-arrow-right"></i> Déconnexion</a>
</div>
<div class="main">
<div class="mb-4"><h2 class="dashboard-title">Tableau de bord</h2><div class="dashboard-subtitle">Bienvenue à la Pharmacie de Torokorobougou</div></div>
<div class="row">
<?php
$stats=[['bi-capsule','Total Produits','25600','produits.php','Voir les produits'],['bi-box-seam','En Stock','18700','inventaire.php','Consulter le stock'],['bi-exclamation-triangle-fill','Rupture','12','inventaire.php','Voir les ruptures'],['bi-calendar-event','Péremption','10','produits.php','Voir les produits'],['bi-people-fill','Clients','321','facturation.php','Voir les clients'],['bi-truck','Fournisseurs','15','fournisseurs.php','Voir les fournisseurs'],['bi-currency-dollar',"Chiffre d'affaires",'2 500 000','facturation.php','Voir les ventes'],['bi-receipt','Ventes','2300','facturation.php','Voir les ventes']];
foreach($stats as $stat):
?><div class="col-xl-3 col-md-6 mb-4"><div class="stat-card"><div class="stat-top"><div class="stat-icon"><i class="bi <?=htmlspecialchars($stat[0])?>"></i></div><div class="ms-3"><p class="stat-title"><?=htmlspecialchars($stat[1])?></p><h3 class="stat-number"><?=htmlspecialchars($stat[2])?></h3></div></div><a href="<?=htmlspecialchars($stat[3])?>" class="stat-link"><?=htmlspecialchars($stat[4])?> →</a></div></div><?php endforeach; ?>
</div>
<div class="row mb-4">
<div class="col-lg-6 mb-4"><div class="chart-card"><h5 class="chart-title"><i class="bi bi-bar-chart-fill text-success"></i> Ventes mensuelles</h5><div class="bar-chart"><div class="chart-lines"><span></span><span></span><span></span><span></span></div><?php foreach([35=>'Jan',45=>'Fév',30=>'Mar',55=>'Avr',48=>'Mai',70=>'Juin',90=>'Juil',65=>'Août',75=>'Sep',55=>'Oct',80=>'Nov',95=>'Déc'] as $height=>$month): ?><div class="bar" style="height:<?=$height?>%"><span><?=$month?></span></div><?php endforeach; ?></div></div></div>
<div class="col-lg-6 mb-4"><div class="chart-card"><h5 class="chart-title"><i class="bi bi-graph-up-arrow text-success"></i> Médicaments les plus vendus</h5><div class="medicine-chart"><svg viewBox="0 0 600 250" preserveAspectRatio="none"><line x1="0" y1="40" x2="600" y2="40" stroke="#eee"/><line x1="0" y1="90" x2="600" y2="90" stroke="#eee"/><line x1="0" y1="140" x2="600" y2="140" stroke="#eee"/><line x1="0" y1="190" x2="600" y2="190" stroke="#eee"/><polyline points="30,65 160,90 290,120 420,150 550,175" fill="none" stroke="#198754" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><circle cx="30" cy="65" r="7" fill="#198754"/><circle cx="160" cy="90" r="7" fill="#198754"/><circle cx="290" cy="120" r="7" fill="#198754"/><circle cx="420" cy="150" r="7" fill="#198754"/><circle cx="550" cy="175" r="7" fill="#198754"/></svg><div class="medicine-labels"><span>Doliprane</span><span>Amoxicilline</span><span>Coartem</span><span>Efferalgan</span><span>Fervex</span></div><div class="medicine-values"><span>250</span><span>210</span><span>185</span><span>160</span><span>140</span></div></div></div></div>
</div>
<div class="row">
<div class="col-lg-3 col-md-6 mb-4"><div class="dashboard-card"><div class="dashboard-card-header"><i class="bi bi-exclamation-triangle"></i> Alertes</div><ul class="dashboard-list"><li>⚠ Rupture <span class="float-end">12 médicaments</span></li><li>⚠ Péremption <span class="float-end">8 produits</span></li><li>⚠ Stock faible <span class="float-end">15 produits</span></li></ul></div></div>
<div class="col-lg-3 col-md-6 mb-4"><div class="dashboard-card"><div class="dashboard-card-header"><i class="bi bi-box-arrow-in-down"></i> Dernières entrées</div><ul class="dashboard-list"><li>Doliprane <span class="float-end">+50</span></li><li>Amoxicilline <span class="float-end">+100</span></li><li>Vitamine C <span class="float-end">+60</span></li></ul></div></div>
<div class="col-lg-3 col-md-6 mb-4"><div class="dashboard-card"><div class="dashboard-card-header"><i class="bi bi-cart-check"></i> Dernières ventes</div><ul class="dashboard-list"><li>Vente V3 <span class="float-end">15 000 FCFA</span></li><li>Vente V2 <span class="float-end">8 500 FCFA</span></li><li>Vente V1 <span class="float-end">12 000 FCFA</span></li></ul></div></div>
<div class="col-lg-3 col-md-6 mb-4"><div class="dashboard-card"><div class="dashboard-card-header"><i class="bi bi-lightning-fill"></i> Accès rapides</div><a href="produits.php" class="quick-link"><i class="bi bi-plus-circle"></i> Ajouter un produit</a><a href="entrees.php" class="quick-link"><i class="bi bi-box-arrow-in-down"></i> Nouvelle entrée</a><a href="facturation.php" class="quick-link"><i class="bi bi-cart-plus"></i> Nouvelle vente</a><a href="inventaire.php" class="quick-link"><i class="bi bi-card-checklist"></i> Inventaire</a><a href="produits.php" class="quick-link"><i class="bi bi-box-seam"></i> Consulter le stock</a></div></div>
</div>
</div>
</div>
</body>
</html>
