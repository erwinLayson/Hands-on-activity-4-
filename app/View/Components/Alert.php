<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Alert extends Component
{
    public $type;
    public $message;
    public $bgColor;

    public function __construct($type = 'error', $message = 'Something went wrong. Please try again.')
    {
        $this->type = $type;
        $this->message = $message;

        if ($this->type === 'error') {
            $this->bgColor = 'bg-red-100 border border-red-400 text-red-700';
            $this->message = $this->message ?? 'Something went wrong. Please try again.';
        } elseif ($this->type === 'success') {
            $this->bgColor = 'bg-green-100 border border-green-400 text-green-700';
            $this->message = $this->message ?? 'Operation completed successfully!';
        } else {
            $this->bgColor = 'bg-gray-100 border border-gray-400 text-gray-700';
            $this->message = $this->message ?? 'This is a default alert message.';
        }
    }

    public function render()
    {
        return view('components.alert');
    }
}
