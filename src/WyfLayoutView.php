<?php
namespace ntentan\wyf;

use ntentan\honam\Templates;
use ntentan\http\StringStream;
use ntentan\mvc\View;

class WyfLayoutView extends View
{
    public function setTemplate($template)
    {
        parent::setTemplate("wyf_dynamic");
    }
}
