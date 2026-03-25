<?php

class App
{
    private $request;
    private $renderer;

    public function __construct(Request $req, Renderer $renderer)
    {
        $this->request = $req;
        $this->renderer = $renderer;
    }

    public function run(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handlePost();
        } else {
            $this->handleGet();
        }
    }

    private function handlePost(): void
    {
        $validation = $this->request->validate();

        if (empty($validation['errors'])) {
            $data = $validation['data'];
            $generator = new RandomGenerator($data['n'], $data['min'], $data['max']);
            $numbers = $generator->generate();

            $stats = [
                'sum' => $generator->getSum(),
                'average' => $generator->getAverage(),
                'min' => $generator->getMin(),
                'max' => $generator->getMax()
            ];

            $_SESSION['results'] = [
                'numbers' => $numbers,
                'stats' => $stats,
                'input' => $data
            ];
            $_SESSION['errors'] = [];
        } else {
            $_SESSION['errors'] = $validation['errors'];
            $_SESSION['previous_input'] = $validation['data'];
            unset($_SESSION['results']);
        }

        header('Location: ./index.php');
        exit;
    }

    private function handleGet(): void
    {
        $errors = [];
        $results = null;
        $previousInput = [];

        if (isset($_SESSION['errors'])) {
            $errors = $_SESSION['errors'];
            unset($_SESSION['errors']);
        }

        if (isset($_SESSION['previous_input'])) {
            $previousInput = $_SESSION['previous_input'];
            unset($_SESSION['previous_input']);
        }

        if (isset($_SESSION['results'])) {
            $results = $_SESSION['results'];
            unset($_SESSION['results']);
        }

        $formHtml = $this->renderer->renderForm($previousInput);
        $resultsHtml = '';

        if ($results !== null) {
            $resultsHtml = $this->renderer->renderResults(
                $results['numbers'],
                $results['stats'],
                $previousInput
            );
        }

        $this->renderPage($formHtml, $resultsHtml, $errors);
    }

    private function renderPage(string $formHtml, string $resultsHtml, array $errors): void
    {
        echo '<!DOCTYPE html>';
        echo '<html lang="es">';
        echo '<head>';
        echo '<meta charset="UTF-8">';
        echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
        echo '<title>Generador de Números Aleatorios</title>';
        echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">';
        echo '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">';
        echo '<style>';
        echo 'body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }';
        echo '.card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }';
        echo '.card-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 15px 15px 0 0 !important; padding: 1.5rem; }';
        echo '.btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; padding: 10px 30px; }';
        echo '.btn-primary:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.2); transition: all 0.3s ease; }';
        echo '.table { border-radius: 10px; overflow: hidden; }';
        echo '.stats-card { background: #f8f9fa; border-radius: 10px; padding: 15px; text-align: center; transition: transform 0.3s ease; }';
        echo '.stats-card:hover { transform: translateY(-5px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }';
        echo '.stats-card i { font-size: 2rem; color: #667eea; margin-bottom: 10px; }';
        echo '.stats-card h3 { font-size: 1.5rem; margin: 10px 0; color: #333; }';
        echo '.stats-card p { color: #666; margin: 0; }';
        echo '.alert { border-radius: 10px; border: none; }';
        echo '.form-control:focus { border-color: #667eea; box-shadow: 0 0 0 0.2rem rgba(102,126,234,0.25); }';
        echo '</style>';
        echo '</head>';
        echo '<body>';
        echo '<div class="container py-5">';
        echo '<div class="row justify-content-center">';
        echo '<div class="col-lg-8">';
        
        echo '<div class="card">';
        echo '<div class="card-header text-center">';
        echo '<h1 class="h3 mb-0"><i class="bi bi-shuffle me-2"></i>Generador de Números Aleatorios</h1>';
        echo '<p class="mb-0 mt-2">Genera números aleatorios y visualiza estadísticas al instante</p>';
        echo '</div>';
        echo '<div class="card-body p-4">';

        if (!empty($errors)) {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">';
            echo '<i class="bi bi-exclamation-triangle-fill me-2"></i>';
            foreach ($errors as $error) {
                echo '<p class="mb-0">' . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . '</p>';
            }
            echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
            echo '</div>';
        }

        echo $formHtml;

        if (!empty($resultsHtml)) {
            echo '<hr class="my-4">';
            echo '<h2 class="h4 mb-4"><i class="bi bi-graph-up me-2"></i>Resultados</h2>';
            echo $resultsHtml;
        }

        echo '</div>';
        echo '</div>';
        
        echo '</div>';
        echo '</div>';
        echo '</div>';
        
        echo '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>';
        echo '</body>';
        echo '</html>';
    }
}