<?php
$dir = __DIR__ . '/resources/views';
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
$count = 0;

foreach ($iterator as $file) {
    if ($file->getExtension() !== 'php') continue;
    $content = file_get_contents($file->getPathname());
    $new = $content;

    // Pattern: ${{ number_format → ₹{{ number_format
    $new = str_replace('${{ number_format', '₹{{ number_format', $new);

    // Pattern: >${{ → >₹{{
    $new = str_replace('>${{', '>₹{{', $new);

    // Pattern: <span>$0.00</span>
    $new = str_replace('>$0.00<', '>₹0.00<', $new);

    // Pattern: "$10 / week" style in HTML text (dollar before digits)
    $new = preg_replace('/(\s|>)\$(\d)/', '$1₹$2', $new);

    // Pattern: config('app.currency', '$')
    $new = str_replace("config('app.currency', '\$')", "'₹'", $new);

    // Remove any remaining ${{ that got missed
    $new = str_replace('${{', '₹{{', $new);

    if ($new !== $content) {
        file_put_contents($file->getPathname(), $new);
        echo 'Fixed: ' . $file->getPathname() . PHP_EOL;
        $count++;
    }
}
echo "Done: $count files fixed" . PHP_EOL;
