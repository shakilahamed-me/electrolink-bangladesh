<?php

namespace App\View\Components;

use Illuminate\View\Component;

class BaseTable extends Component
{
    public $datas,$dataFields,$tableHeaders;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($tableHeaders,$dataFields,$datas)
    {
        $this->datas=$datas;
        $this->dataFields=$dataFields;
        $this->tableHeaders=$tableHeaders;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.base-table');
    }
}
