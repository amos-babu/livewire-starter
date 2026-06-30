<?php

namespace App\Livewire;

use App\Models\TodoList;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class Todo extends Component
{
    use WithPagination;

    #[Rule('required|min:3|max:50')]
    public $name;

    public $search;

    #[Rule('required|min:3|max:50')]
    public $editingTodoName;

    public $editingTodoId;



    public function create()
    {
        //validate
        $validated = $this->validateOnly('name');

        //create
        TodoList::create($validated);

        //clear
        $this->reset('name');

        //send falsh message
        session()->flash('success', 'Created.');

        $this->resetPage();
    }

    public function delete($todoID)
    {
        try {
            TodoList::findOrFail($todoID)->delete();
        } catch (Exception $e) {
            session()->flash('error', 'Failed to delete to do');
            return;
        }
    }

    public function edit($todoID)
    {
        $this->editingTodoId = $todoID;
        $this->editingTodoName = TodoList::find($todoID)->name;
    }

    public function toggle($todoID)
    {
        $todo = TodoList::find($todoID);
        $todo->completed = !$todo->completed;
        $todo->save();
    }

    public function cancelEdit()
    {
        $this->reset('editingTodoId', 'editingTodoName');
    }

    public function update()
    {
        try {
            $this->validateOnly('editingTodoName');

            TodoList::find($this->editingTodoId)->update(
                [
                    'name' => $this->editingTodoName
                ]
            );
        } catch (Exception $e) {
            session()->flash('error', 'Failed to delete to do');
            return;
        }

        $this->cancelEdit();
    }

    //model binding  {laravel automaticatically detect the ID from *
    //* frontend using route model binding}
    // public function delete(TodoList $todolist)
    // {
    //     $todolist->delete();
    // }

    public function render()
    {

        return view('livewire.todo', [
            'todos' => TodoList::latest()->where('name', 'like', "%{$this->search}%")->paginate(5)
        ]);
    }
}
