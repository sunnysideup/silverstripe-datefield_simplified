<?php


namespace Sunnysideup\DatefieldSimplified;

use SilverStripe\Core\Injector\Injector;
use Sunnysideup\DatefieldSimplified\SimpleDateField;
use SilverStripe\Control\Controller;

class SimpleDateFieldController extends Controller
{
    private static $allowed_actions = [
        "ajaxvalidation" => true
    ];

    private static $url = 'formfields-simpledatefield';

    /**
     *
     * @param HTTPRequest
     * @return String (JSON)
     */
    public function ajaxvalidation($request)
    {
        $rawInput = '';
        $value = $request->getVar('value');
        if (is_string($value)) {
            $rawInput = $value;
        }
        $obj = Injector::inst()->get(SimpleDateField::class, $asSingleton = true, ["temp", "temp"]);
        $this->getResponse()->addHeader('Content-Type', 'application/json; charset=utf-8');
        $this->getResponse()->addHeader('X-Content-Type-Options', 'nosniff');
        return $obj->ConverToFancyDate($rawInput);
    }
}
