$a = 'Hallo';
$b = 'Dunia';
$c = $a.$b;
// nilai $c adalah String 'HaloDunia'
// tidak ada spasi

$c = $a.' '.$b;
// nilai $c adalah String 'Halo Dunia'

//menggabungkan string tanpa pakai 2 variabel

$a = 'Hallo';
$a = $a.' Dunia';
// nilai $a adalah String 'Halo Dunia'

//atau dengan cara singkat

$a = 'Hallo';
$a .= ' Dunia';
// nilai $a adalah String 'Halo Dunia'
