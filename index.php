<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SB Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

    <nav class="bg-white shadow-sm py-4">
        <div class="container mx-auto px-6 flex justify-between items-center">
            <h1 class="text-xl font-bold text-blue-600 tracking-tight">Zip<span class="text-gray-800">Drive</span></h1>
            <div class="text-sm text-gray-500">Public Repository</div>
        </div>
    </nav>

    <header class="bg-white border-b border-gray-100 py-12 px-6">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-4">Download Resources</h2>
            <p class="text-gray-600 text-lg">Semua aset file dalam format .zip tersedia di bawah ini. Aman, cepat, dan mudah diakses.</p>
        </div>
    </header>

    <main class="container mx-auto px-6 py-12 max-w-5xl">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php
            $dir = "uploads/";
            
            // Cek jika folder ada, jika tidak tampilkan pesan
            if (!is_dir($dir)) {
                echo "<div class='col-span-full text-center py-10 bg-yellow-50 text-yellow-700 rounded-lg'>Folder 'uploads' tidak ditemukan.</div>";
            } else {
                $files = array_diff(scandir($dir), array('.', '..'));
                $zipCount = 0;

                foreach ($files as $file) {
                    if (pathinfo($file, PATHINFO_EXTENSION) == 'zip') {
                        $zipCount++;
                        $fileSize = round(filesize($dir . $file) / 1024 / 1024, 2); // Ukuran dalam MB
                        ?>
                        <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-300 border border-gray-100 p-6 flex flex-col justify-between">
                            <div>
                                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center mb-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <h3 class="font-semibold text-gray-800 truncate mb-1" title="<?php echo $file; ?>">
                                    <?php echo $file; ?>
                                </h3>
                                <p class="text-xs text-gray-400 mb-6 uppercase tracking-wider font-medium">
                                    ZIP ARCHIVE • <?php echo ($fileSize > 0) ? $fileSize . " MB" : "< 0.1 MB"; ?>
                                </p>
                            </div>
                            
                            <a href="download.php?file=<?php echo urlencode($file); ?>" 
                               class="inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-colors duration-200 gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                  <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                                Download
                            </a>
                        </div>
                        <?php
                    }
                }

                if ($zipCount === 0) {
                    echo "<div class='col-span-full text-center py-20 text-gray-400 font-medium'>Belum ada file ZIP yang diunggah.</div>";
                }
            }
            ?>
        </div>
    </main>

    <footer class="mt-20 py-8 border-t border-gray-100 text-center text-gray-400 text-sm">
        &copy; <?php echo date("Y"); ?> ZipDrive - Powered by PHP & Tailwind
    </footer>

</body>
</html>