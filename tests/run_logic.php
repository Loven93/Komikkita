<?php
// Pelari uji tanpa PHPUnit: memuat kelas murni langsung
spl_autoload_register(function($c){ $f=''.__DIR__.'/../app/'.str_replace(['App\\','\\'],['','/'],$c).'.php'; if(file_exists($f)) require $f; });
// stub minimal agar WebhookProcessor termuat (hanya method statis diuji)
class_alias("App\\Services\\SubscriptionPeriod","P"); class_alias("App\\Services\\WebhookProcessor","W");
$ok=0;$bad=0; $t=function($n,$c)use(&$ok,&$bad){ $c?$ok++:$bad++; echo ($c?'PASS ':'FAIL ').$n."\n"; };
$paid=new DateTimeImmutable('2026-12-10 10:00:00');
[,$e]=P::compute(null,$paid,7); $t('baru +7 hari',$e->format('Y-m-d H:i')==='2026-12-17 10:00');
[,$e]=P::compute(new DateTimeImmutable('2026-12-12'),$paid,30); $t('perpanjangan dari end_date',$e->format('Y-m-d')==='2027-01-11');
[,$e]=P::compute(new DateTimeImmutable('2026-12-01'),$paid,1); $t('end_date lampau diabaikan',$e->format('Y-m-d H:i')==='2026-12-11 10:00');
[,$e]=P::compute(null,$paid,365); $t('tahunan 365 hari',$e->format('Y-m-d')==='2027-12-10');
$va=['payment_id'=>'p','external_id'=>'KK-1','amount'=>8000]; $qr=['event'=>'qr.payment','data'=>['reference_id'=>'KK-2','amount'=>1200,'status'=>'SUCCEEDED']];
$t('VA orderId',W::orderIdFrom($va)==='KK-1'); $t('VA paid',W::isPaidEvent($va));
$t('QR orderId',W::orderIdFrom($qr)==='KK-2'); $t('QR paid',W::isPaidEvent($qr)); $t('QR amount',W::amountFrom($qr)===1200);
$t('QR gagal bukan paid',!W::isPaidEvent(['event'=>'qr.payment','data'=>['status'=>'FAILED']]));
$t('payload tanpa payment_id bukan paid',!W::isPaidEvent(['external_id'=>'X','status'=>'PENDING']));
echo "\n$ok lulus, $bad gagal\n";
