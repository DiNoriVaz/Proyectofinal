<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\User;
use App\Models\Book;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    // Listado
    public function index()
    {
        $loans = Loan::with(['user', 'book'])->get();
        return view('loan.index', compact('loans'));
    }

    // Formulario crear préstamo
    public function create()
    {
        $users = User::all();
        $books = Book::all();
        return view('loan.create', compact('users', 'books'));
    }

    // Guardar préstamo
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'book_id' => 'required',
            'fecha_prestamo' => 'required|date',
            'fecha_entrega'  => 'nullable|date'
        ]);

        Loan::create($request->all());

        return redirect()->route('loans.index')->with('success', 'Préstamo creado correctamente');
    }

    // Mostrar
    public function show(Loan $loan)
    {
        return view('loan.show', compact('loan'));
    }

    // Formulario editar
    public function edit(Loan $loan)
    {
        $users = User::all();
        $books = Book::all();
        return view('loan.edit', compact('loan', 'users', 'books'));
    }

    // Actualizar
    public function update(Request $request, Loan $loan)
    {
        $request->validate([
            'user_id' => 'required',
            'book_id' => 'required',
        ]);

        $loan->update($request->all());

        return redirect()->route('loans.index')->with('success', 'Préstamo actualizado');
    }

    // Borrar
    public function destroy(Loan $loan)
    {
        $loan->delete();
        return redirect()->route('loans.index')->with('success', 'Préstamo eliminado');
    }
}
