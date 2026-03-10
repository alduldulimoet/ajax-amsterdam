<?  
// Array with names
$a[] = "Ahmad Faruk";
$a[] = "Aerizt";
$a[] = "April";
$a[] = "Carolilne";
$a[] = "Dave";
$a[] = "Dennis";
$a[] = "Dharma";
$a[] = "Fenny";
$a[] = "Forbe";
$a[] = "Felix";
$a[] = "jordan";
$a[] = "Jhon";
$a[] = "Jo Calvin";
$a[] = "Joshua";
$a[] = "Juan";
$a[] = "Kellyn";
$a[] = "LOvieko";
$a[] = "Marvel";
$a[] = "Moshe";
$a[] = "Nathan";
$a[] = "NIcholas";
$a[] = "Nur";
$a[] = "Puspita";
$a[] = "Quincy";
$a[] = "Radhitya";
$a[] = "Regina";
$a[] = "Reynard";
$a[] = "RYo";
$a[] = "Samuel";
$a[] = "Valentino";
$a[] = "Zanvil";

// get the q parameter from URL
$q = $_REQUEST["q"];

$hint = "";

// lookup all hints from array if $q is different from ""
if ($q !== "") {
  $q = strtolower($q);
  $len=strlen($q);
  foreach($a as $name) {
    if (stristr($q, substr($name, 0, $len))) {
      if ($hint === "") {
        $hint = $name;
      } else {
        $hint .= ", $name";
      }
    }
  }
}

// Output "no suggestion" if no hint was found or output correct values
echo $hint === "" ? "no suggestion" : $hint;