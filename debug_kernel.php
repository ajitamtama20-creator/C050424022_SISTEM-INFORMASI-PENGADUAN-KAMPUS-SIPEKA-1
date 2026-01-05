<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
try {
    $ref = new ReflectionObject($kernel);
    if ($ref->hasProperty('routeMiddleware')) {
        $prop = $ref->getProperty('routeMiddleware');
        $prop->setAccessible(true);
        $val = $prop->getValue($kernel);
        echo "Kernel routeMiddleware:\n";
        print_r($val);
    } else {
        echo "Property routeMiddleware not found on kernel class\n";
        echo "Class: " . get_class($kernel) . "\n";
        echo "Reflection properties:\n";
        foreach ($ref->getProperties() as $p) {
            echo $p->getName() . "\n";
        }
    }
} catch (Throwable $e) {
    echo "Exception: " . $e->getMessage() . "\n";
}
