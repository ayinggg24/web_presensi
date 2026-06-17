<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuGroup extends Model
{
    protected $fillable = ['nama', 'urutan'];

    public function forms()
    {
        return $this->hasMany(MenuForm::class, 'menu_group_id')->orderBy('urutan');
    }
}
