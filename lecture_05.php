<?php
/*
Slide 78: Practical Lab 1 — Date Formatter
CS.SE.0524 • Web Development II • Lecture 5 • Date, Time & Time Zones
78
Display today's date in at least five formats.
Display current time in 12-hour and 24-hour formats.
Display full Lectureday and month names.
Set Asia/Kabul explicitly.
Explain every format character used.

Slide 79: Practical Lab 2 — Event Countdown
CS.SE.0524 • Web Development II • Lecture 5 • Date, Time & Time Zones
79
Create a future event date.
Create the current DateTime.
Calculate the difference.
Display remaining days.
Show 'Event passed' when appropriate.

Slide 80: Practical Lab 3 — Appointment Form
CS.SE.0524 • Web Development II • Lecture 5 • Date, Time & Time Zones
80
Create date and time inputs.
Interpret values using Asia/Kabul.
Validate that the appointment is not in the past.
Display the formatted appointment.
Show validation errors clearly.

Slide 81: Practical Lab 4 — Age Calculator
CS.SE.0524 • Web Development II • Lecture 5 • Date, Time & Time Zones
81
Create a date-of-birth form.
Parse the submitted date.
Validate the date.
Calculate age using diff().
Display years and optionally months/days.

Slide 82: Practical Lab 5 — Assignment Deadline
CS.SE.0524 • Web Development II • Lecture 5 • Date, Time & Time Zones
82
Define a submission deadline.
Compare current time with deadline.
Display Open or Closed.
Calculate remaining days/hours.
Test dates before and after the deadline.

Slide 83: Practical Lab 6 — Time Zone Converter
CS.SE.0524 • Web Development II • Lecture 5 • Date, Time & Time Zones
83
Create a DateTime in UTC.
Convert it to Asia/Kabul.
Convert it to at least one additional named zone.
Display zone name and offset.
Explain why manual offset arithmetic is discouraged.

Slide 84: Practical Lab 7 — Date Range Generator
CS.SE.0524 • Web Development II • Lecture 5 • Date, Time & Time Zones
84
Choose a start date and end date.
Use DatePeriod with a one-day interval.
Display every date in an HTML table.
Add Lectureday names.
Highlight Lectureends using PHP logic.

Slide 85: Practical Lab 8 — Activity Log
CS.SE.0524 • Web Development II • Lecture 5 • Date, Time & Time Zones
85
Reuse file handling from Lecture 4.
Append user activity to a log file.
Store an ISO-style timestamp with every entry.
Set a known time zone.
Read and display the log.
*/

function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function val($a,$k,$d=''): string { return is_string($a[$k]??null)?trim($a[$k]):$d; }
function show($v): void { echo '<pre>'.h(print_r($v,true)).'</pre>'; }
function lab($n): void { global $labs; echo '<h2>'.h($labs[$n-1]).'</h2>'; }
function field($n,$v='',$type='text'): void { echo '<label>'.h($n).' <input name="'.h($n).'" type="'.h($type).'" value="'.h($v).'"></label> '; }
function form($action,$method='post'): void { echo '<form method="'.h($method).'"><input type="hidden" name="action" value="'.h($action).'">'; if($method==='post') echo '<input type="hidden" name="csrf" value="'.h($_SESSION['csrf']).'">'; }
function endform($label='Submit'): void { echo '<button>'.h($label).'</button></form>'; }
function table($rows): void { if(!$rows){echo '<p>No matching records found.</p>';return;} echo '<table><tr>'; foreach(array_keys(reset($rows)) as $k) echo '<th>'.h($k).'</th>'; echo '</tr>'; foreach($rows as $r){echo '<tr>';foreach($r as $v)echo '<td>'.h($v).'</td>';echo '</tr>';}echo '</table>'; }
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$action=val($_POST,'action',val($_GET,'action'));
$post=($_SERVER['REQUEST_METHOD']??'GET')==='POST';
if($post && !hash_equals($_SESSION['csrf'],val($_POST,'csrf'))){http_response_code(403);exit('Invalid CSRF token');}
function redirect($query=''): void { header('Location: '.basename(__FILE__).$query, true, 303); exit; }

$title="Lecture 05 \u2014 Practical Labs";
$labs=["Practical Lab 1 — Date Formatter","Practical Lab 2 — Event Countdown","Practical Lab 3 — Appointment Form","Practical Lab 4 — Age Calculator","Practical Lab 5 — Assignment Deadline","Practical Lab 6 — Time Zone Converter","Practical Lab 7 — Date Range Generator","Practical Lab 8 — Activity Log"];
date_default_timezone_set('Asia/Kabul');$now=new DateTime();function parseDate($fmt,$s){$d=DateTime::createFromFormat('!'.$fmt,$s);return $d&&$d->format($fmt)===$s?$d:null;}$log=sys_get_temp_dir().'/web2_date_'.hash('sha256',session_id()).'.log';if($post&&$action==='activity')file_put_contents($log,date('c').' '.str_replace(["\r","\n"],' ',val($_POST,'activity'))."\n",FILE_APPEND|LOCK_EX);
echo '<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>PHP Labs</title><style>body{font:16px system-ui;max-width:1000px;margin:30px auto;padding:0 16px;color:#183047}h2{border-top:1px solid #ccc;padding-top:16px}input,select,button,textarea{padding:8px;margin:5px}table{border-collapse:collapse}td,th{border:1px solid #ccc;padding:8px}pre{white-space:pre-wrap;background:#eef3f6;padding:12px}form{margin:12px 0}a{margin:5px}</style><h1>'.h($title).'</h1>';

lab(1);foreach(['Y-m-d'=>'year-month-day','d/m/Y'=>'day/month/year','j F Y'=>'day full month year','D, M j'=>'short weekday/month day','l, F d, Y'=>'full weekday/month day year','h:i:s A'=>'12-hour:minute:second AM/PM','H:i:s'=>'24-hour:minute:second'] as $fmt=>$desc)echo h($fmt.' = '.date($fmt).' ('.$desc.')').'<br>';
lab(2);$event=new DateTime('2027-01-01');echo $event<$now?'Event passed':$now->diff($event)->days.' days remaining';
lab(3);form('appointment');field('date','','date');field('time','','time');endform();if($action==='appointment'){$d=parseDate('Y-m-d H:i',val($_POST,'date').' '.val($_POST,'time'));echo $d&&$d>=$now?h($d->format('l, d F Y H:i')):'Invalid or past appointment';}
lab(4);form('age');field('birth','','date');endform();if($action==='age'){$d=parseDate('Y-m-d',val($_POST,'birth'));echo $d&&$d<=$now?h($d->diff($now)->format('%y years %m months %d days')):'Invalid birth date';}
lab(5);$deadline=new DateTime('2027-01-15 17:00');foreach([$now,new DateTime('2027-01-14'),new DateTime('2027-01-16')] as $d)echo h($d->format('c').' '.($d<=$deadline?'Open: '.$d->diff($deadline)->format('%a days %h hours'):'Closed')).'<br>';
lab(6);$utc=new DateTime('now',new DateTimeZone('UTC'));foreach(['UTC','Asia/Kabul','America/New_York'] as $z){$d=(clone $utc)->setTimezone(new DateTimeZone($z));echo h($d->format('Y-m-d H:i:s e P')).'<br>';}echo 'Named zones handle offset changes automatically.';
lab(7);$start=new DateTime('2027-01-01');$end=new DateTime('2027-01-08');echo '<table>';foreach(new DatePeriod($start,new DateInterval('P1D'),$end) as $d)echo '<tr'.(in_array($d->format('N'),['6','7'])?' style="background:#ddd"':'').'><td>'.h($d->format('Y-m-d l')).'</td></tr>';echo '</table>';
lab(8);form('activity');field('activity');endform();if(is_file($log))show(file_get_contents($log));

echo "</html>";
