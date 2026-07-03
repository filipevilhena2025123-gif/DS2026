<?php
    
    namespace App\Http\Controllers;
    
    use App\Http\Controllers\Controller;
    use Illuminate\Http\Request;
    
    class UtilController extends Controller
    {
        // ...existing code...
        public function homepage() {
            return view('homepage');

            }
// ...existing code...

    public function cursos()
    {
        $Istec_Cursos = [
            'ciberseguranca' => 'Curso de Cibersegurança',
            'programacao' => 'Curso de Programação',
            'design' => 'Curso de Design',
            'marketing' => 'Curso de Marketing',
        ];
        
        return view('cursos', ['Istec_Cursos' => $Istec_Cursos]);
    }

// ...existing code...
        public function home()
        {
            return view('home');
        }
    
        // Removed duplicate cursos() method. See the earlier cursos() that provides data to the view.
    
        public function show($nome)
        {
            return '<h1>' . ucfirst($nome) . '</h1><p>Curso de ' . ucfirst($nome) . '</p>';
        }
    }
