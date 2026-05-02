<?php
// ler_livro.php
if(!isset($_GET['arquivo'])) {
    die("Arquivo não especificado!");
}

$arquivo = basename($_GET['arquivo']); // evita path traversal
$caminho = "uploads/" . $arquivo;

if(!file_exists($caminho)) {
    die("Arquivo não encontrado!");
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ler Livro</title>
<style>
body { margin:0; padding:0; background:#f5f5f5; display:flex; justify-content:center; align-items:center; height:100vh; }
#pdf-viewer { width:80%; height:90vh; border:1px solid #ccc; border-radius:10px; box-shadow:0 0 15px rgba(0,0,0,0.2); }
</style>
</head>
<body>

<canvas id="pdf-viewer"></canvas>

<script src="pdfjs/build/pdf.js"></script>
<script>
const url = '<?php echo $caminho; ?>';

pdfjsLib.GlobalWorkerOptions.workerSrc = 'pdfjs/build/pdf.worker.js';

let pdfDoc = null,
    pageNum = 1,
    scale = 1.2,
    canvas = document.getElementById('pdf-viewer'),
    ctx = canvas.getContext('2d');

function renderPage(num) {
    pdfDoc.getPage(num).then(function(page) {
        let viewport = page.getViewport({scale: scale});
        canvas.height = viewport.height;
        canvas.width = viewport.width;

        let renderCtx = {
            canvasContext: ctx,
            viewport: viewport
        };
        page.render(renderCtx);
    });
}

pdfjsLib.getDocument(url).promise.then(function(pdf) {
    pdfDoc = pdf;
    renderPage(pageNum);
});
</script>

</body>
</html>