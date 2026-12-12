<?php
/*
Slide 78: Practical Lab 1 — Student Class
CS.SE.0524 • Web Development II • Lecture 6 • Object-Oriented Programming in PHP
77
Create a Student class.
Add id, name and email properties.
Use a constructor.
Add introduce() and getEmail() methods.
Create at least three objects.
Display their information.

Slide 79: Practical Lab 2 — Bank Account Encapsulation
CS.SE.0524 • Web Development II • Lecture 6 • Object-Oriented Programming in PHP
78
Create BankAccount.
Make balance private.
Implement deposit().
Implement withdraw() with validation.
Implement getBalance().
Prevent invalid negative operations.

Slide 80: Practical Lab 3 — Inheritance
CS.SE.0524 • Web Development II • Lecture 6 • Object-Oriented Programming in PHP
79
Create Person as a parent class.
Create Student and Teacher subclasses.
Add shared properties to Person.
Override role() in each child.
Use parent:: in at least one method.

Slide 81: Practical Lab 4 — Abstract Payment
CS.SE.0524 • Web Development II • Lecture 6 • Object-Oriented Programming in PHP
80
Create abstract Payment class.
Define abstract pay(float $amount).
Create CashPayment.
Create CardPayment.
Implement different behavior.
Test both implementations.

Slide 82: Practical Lab 5 — Interface & Polymorphism
CS.SE.0524 • Web Development II • Lecture 6 • Object-Oriented Programming in PHP
81
Create Notifier interface.
Implement EmailNotifier.
Implement SmsNotifier.
Create a function accepting Notifier.
Pass both implementations to the same function.
Explain polymorphism.

Slide 83: Practical Lab 6 — Product Inventory
CS.SE.0524 • Web Development II • Lecture 6 • Object-Oriented Programming in PHP
82
Create Product class with private state.
Use typed constructor parameters.
Implement increaseStock() and decreaseStock().
Prevent stock from becoming negative.
Implement getInventoryValue().

Slide 84: Practical Lab 7 — Trait & Namespace
CS.SE.0524 • Web Development II • Lecture 6 • Object-Oriented Programming in PHP
83
Create a Logger trait.
Use it in two classes.
Place classes inside an App namespace.
Import classes using use.
Organize files into logical folders.

Slide 85: Practical Lab 8 — OOP Form Processing
CS.SE.0524 • Web Development II • Lecture 6 • Object-Oriented Programming in PHP
84
Create an HTML student-registration form.
Create a Student class.
Validate submitted data.
Instantiate Student only when data is valid.
Display the object through methods rather than direct internal-property access.
*/
namespace App;
use App\Student;use App\Teacher;use App\ServiceA;use App\ServiceB;use \InvalidArgumentException;
class Person{public function __construct(protected string $name){}public function role():string{return 'Person: '.$this->name;}}
class Student extends Person{public function __construct(private int $id,string $name,private string $email){parent::__construct($name);}public function introduce():string{return "$this->id: $this->name";}public function getEmail():string{return $this->email;}public function role():string{return parent::role().' (Student)';}}
class Teacher extends Person{public function role():string{return parent::role().' (Teacher)';}}
class BankAccount{private float $balance=0;public function deposit(float $v):void{if($v<=0)throw new InvalidArgumentException('Invalid deposit');$this->balance+=$v;}public function withdraw(float $v):void{if($v<=0||$v>$this->balance)throw new InvalidArgumentException('Invalid withdrawal');$this->balance-=$v;}public function getBalance():float{return $this->balance;}}
abstract class Payment{abstract public function pay(float $amount):string;}class CashPayment extends Payment{public function pay(float $amount):string{return "Cash: $amount";}}class CardPayment extends Payment{public function pay(float $amount):string{return "Card: $amount";}}
interface Notifier{public function send(string $m):string;}class EmailNotifier implements Notifier{public function send(string $m):string{return 'Email: '.$m;}}class SmsNotifier implements Notifier{public function send(string $m):string{return 'SMS: '.$m;}}
class Product{public function __construct(private float $price,private int $stock){if($price<0||$stock<0)throw new InvalidArgumentException('Invalid product');}public function increaseStock(int $n):void{if($n<=0)throw new InvalidArgumentException('Invalid increase');$this->stock+=$n;}public function decreaseStock(int $n):void{if($n<=0||$n>$this->stock)throw new InvalidArgumentException('Invalid decrease');$this->stock-=$n;}public function getInventoryValue():float{return $this->price*$this->stock;}}
trait Logger{public function log(string $m):string{return date('c').' '.$m;}}class ServiceA{use Logger;}class ServiceB{use Logger;}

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

$title="Lecture 06 \u2014 Practical Labs";
$labs=["Practical Lab 1 — Student Class","Practical Lab 2 — Bank Account Encapsulation","Practical Lab 3 — Inheritance","Practical Lab 4 — Abstract Payment","Practical Lab 5 — Interface & Polymorphism","Practical Lab 6 — Product Inventory","Practical Lab 7 — Trait & Namespace","Practical Lab 8 — OOP Form Processing"];

echo '<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>PHP Labs</title><style>body{font:16px system-ui;max-width:1000px;margin:30px auto;padding:0 16px;color:#183047}h2{border-top:1px solid #ccc;padding-top:16px}input,select,button,textarea{padding:8px;margin:5px}table{border-collapse:collapse}td,th{border:1px solid #ccc;padding:8px}pre{white-space:pre-wrap;background:#eef3f6;padding:12px}form{margin:12px 0}a{margin:5px}</style><h1>'.h($title).'</h1>';

lab(1);foreach([new Student(1,'Ali','ali@example.com'),new Student(2,'Sara','sara@example.com'),new Student(3,'Omar','omar@example.com')] as $s)show([$s->introduce(),$s->getEmail()]);
lab(2);$b=new BankAccount();$b->deposit(100);$b->withdraw(30);show($b->getBalance());try{$b->withdraw(-1);}catch(InvalidArgumentException $e){show($e->getMessage());}
lab(3);show([(new Student(1,'Ali','a@b.com'))->role(),(new Teacher('Sara'))->role()]);
lab(4);foreach([new CashPayment(),new CardPayment()] as $p)show($p->pay(50));
lab(5);function notify(Notifier $n){return $n->send('Hello');}show([notify(new EmailNotifier()),notify(new SmsNotifier())]);echo 'Same interface, different implementations.';
lab(6);$p=new Product(20,5);$p->increaseStock(3);$p->decreaseStock(2);show($p->getInventoryValue());try{$p->decreaseStock(100);}catch(InvalidArgumentException $e){show($e->getMessage());}
lab(7);show([(new ServiceA())->log('A'),(new ServiceB())->log('B')]);echo 'Namespace and trait are in this file to keep one PHP file per lecture.';
lab(8);form('student');field('name');field('email','','email');endform();if($action==='student'){$name=val($_POST,'name');$email=val($_POST,'email');if($name!==''&&filter_var($email,FILTER_VALIDATE_EMAIL)){$s=new Student(4,$name,$email);show([$s->introduce(),$s->getEmail()]);}else echo 'Invalid name or email';}

echo "</html>";
