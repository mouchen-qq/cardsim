<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Alert extends Component
{
   /**
    * The priority of the alert, i.e., "info", or "warning"
    *
    * @var string
    */
   public $level;

   /**
    * The message or an array of messages to present to the user
    *
    * @var mixed
    */
   public $message;

   /**
    * Create a new component instance.
    *
    * @param  string  $level
    * @param  mixed   $message
    */
   public function __construct(string $level, $message)
   {
      $this->level   = $level;
      $this->message = $message;
   }

   /**
    * Get the view / contents that represent the component.
    *
    * @return View
    */
   public function render() : View
   {
      return view('components.alert');
   }
}