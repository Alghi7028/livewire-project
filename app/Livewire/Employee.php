<?php

namespace App\Livewire;

use App\Models\Employee as ModelsEmployee;
use Illuminate\Database\Eloquent\Model;
use Livewire\Component;
use Livewire\WithPagination;

class Employee extends Component
{

    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public $nama;
    public $email;
    public $alamat;
    public $UpdateData = false;
    public $employeeId;
    public $katakunci;
    public $employee_selected_id = [];
    public $sortColumn = 'nama';
    public $sortDirection = 'asc';

    public function store(){
        $rules = [
            'nama' => 'required|min:6',
            'email' => 'required|email',
            'alamat' => 'required'
        ];

        $pesan = [
            'nama.required' => 'Nama Wajib Diisi',
            'nama.min' => 'Nama Minimal 6 Karakter',
            'email.required' => 'Email Wajib Diisi',
            'email.email' => 'Email Tidak Valid',
            'alamat.required' => 'Alamat Wajib Diisi'
        ];

        $validated =  $this->validate($rules, $pesan);

        // Simpan data ke database
        ModelsEmployee::create($validated);

        session()->flash('message', 'Data Berhasil Disimpan');
        $this->clear();
    }


    public function edit($id){
        $data = ModelsEmployee::find($id);
        $this->nama = $data->nama;
        $this->email = $data->email;
        $this->alamat = $data->alamat;
        $this->UpdateData = true;
        $this->employeeId = $data->id;
    }

    public function update(){
        $rules = [
            'nama' => 'required|min:6',
            'email' => 'required|email',
            'alamat' => 'required'
        ];

        $pesan = [
            'nama.required' => 'Nama Wajib Diisi',
            'nama.min' => 'Nama Minimal 6 Karakter',
            'email.required' => 'Email Wajib Diisi',
            'email.email' => 'Email Tidak Valid',
            'alamat.required' => 'Alamat Wajib Diisi'
        ];

        $validated =  $this->validate($rules, $pesan);

        // Simpan data ke database
        $data = ModelsEmployee::find($this->employeeId);

         $data->update($validated);
        session()->flash('message', 'Data Berhasil Diupdate');
        $this->clear();
    }

    public function clear(){
        $this->nama = '';
        $this->email = '';
        $this->alamat = '';
        $this->UpdateData = false;
        $this->employeeId = '';
        $this->employee_selected_id = [];
    }

    public function delete(){
        if($this->employeeId != ""){
            $id = $this->employeeId;
            ModelsEmployee::find($id)->delete();
        }
        if(count($this->employee_selected_id)){
            for($x = 0; $x < count($this->employee_selected_id); $x++){
                ModelsEmployee::find($this->employee_selected_id[$x])->delete();
            }
        }


        session()->flash('message', 'Data Berhasil Dihapus');
        $this->clear();
    }

    public function delete_confirm($id){
        if($id != ""){
            $this->employeeId = $id;
        }


    }

    public function sort($columnName){
        $this->sortColumn = $columnName;
        $this->sortDirection = $this->sortDirection == 'asc' ? 'desc' : 'asc';
    }
    public function render()
    {
        if ($this->katakunci != null){
            $data = ModelsEmployee::where('nama', 'like', '%'.$this->katakunci.'%')->
            orWhere('email', 'like', '%'.$this->katakunci.'%')->
            orWhere('alamat', 'like', '%'.$this->katakunci.'%')->
            orderBy($this->sortColumn, $this->sortDirection)->paginate(1);
        }else{
            $data = ModelsEmployee::orderBy($this->sortColumn, $this->sortDirection)->paginate(1);
        }
        return view('livewire.employee', ['dataEmployees' => $data]);
    }
}
