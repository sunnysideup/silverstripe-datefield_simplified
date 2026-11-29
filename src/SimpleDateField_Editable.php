<?php


namespace Sunnysideup\DatefieldSimplified;

use SilverStripe\UserForms\Model\EditableFormField;
use SilverStripe\Core\Config\Config;
use Sunnysideup\DatefieldSimplified\SimpleDateField;
use SilverStripe\Forms\CheckboxField;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\FieldGroup;
use SilverStripe\Forms\FieldList;

class SimpleDateField_Editable extends EditableFormField
{
    private static $table_name = 'SimpleDateField_Editable';

    private static $db = [
        "ShowCalendar" => "Boolean",
        "OnlyPastDates" => "Boolean",
        "OnlyFutureDates" => "Boolean",
        "MonthBeforeDay" => "Boolean",
        "ExplanationForEnteringDates" => "Varchar(120)"
    ];

    private static $singular_name = 'Simple Date Field';

    private static $plural_name = 'Simple Date Fields';

    public function Icon()
    {
        return 'userforms/images/editabledatefield.png';
    }

    public function canEdit($member = null)
    {
        return true;
    }

    public function getFieldConfiguration()
    {
        $fields = parent::getFieldConfiguration();
        // eventually replace hard-coded "Fields"?
        $baseName = "Fields[$this->ID]";
        $ShowCalendar = $this->getSetting('ShowCalendar') ?: '0';
        $OnlyPastDates = $this->getSetting('OnlyPastDates') ?: '0';
        $OnlyFutureDates = $this->getSetting('OnlyFutureDates') ?: '0';
        $MonthBeforeDay = $this->getSetting('MonthBeforeDay') ?: '0';
        $ExplanationForEnteringDates = $this->getSetting('ExplanationForEnteringDates') ?: '';
        $extraFields = FieldList::create(FieldGroup::create(_t('SimpleDateField_Editable.DATESETTINGS', 'Date Settings'), CheckboxField::create($baseName . "[CustomSettings][ShowCalendar]", "Show Calendar", $ShowCalendar), CheckboxField::create($baseName . "[CustomSettings][OnlyPastDates]", "Only Past Dates?", $OnlyPastDates), CheckboxField::create($baseName . "[CustomSettings][OnlyFutureDates]", "Only Future Dates?", $OnlyFutureDates), CheckboxField::create($baseName . "[CustomSettings][MonthBeforeDay]", "Month before day (e.g. Jan 11 2011)?", $MonthBeforeDay), TextField::create($baseName . "[CustomSettings][ExplanationForEnteringDates]", "Explanation for entering dates", $ExplanationForEnteringDates)));
        $fields->merge($extraFields);
        return $fields;
    }

    public function getFormField()
    {
        $field = SimpleDateField::create($this->Name, $this->Title);
        if ($this->getSetting('ShowCalendar')) {
            $field->setConfig("showcalendar", true);
        }
        if ($this->getSetting('OnlyPastDates')) {
            $field->setConfig("max", "today");
            Config::modify()->set(SimpleDateField::class, "placeholder_value", '31 jan 1974');
        } elseif ($this->getSetting('OnlyFutureDates')) {
            $field->setConfig("min", "today");
            Config::modify()->set(SimpleDateField::class, "placeholder_value", '31 jan 2023');
        }
        if ($this->getSetting('MonthBeforeDay')) {
            $field->setConfig("dateformat", 'l F j Y');
            Config::modify()->set(SimpleDateField::class, "default_fancy_date_format", 'l F j Y');
            Config::modify()->set(SimpleDateField::class, "month_before_day", true);
        } else {
            Config::modify()->set(SimpleDateField::class, "default_fancy_date_format", 'l j F Y');
            Config::modify()->set(SimpleDateField::class, "month_before_day", false);
        }
        if ($this->getSetting('ExplanationForEnteringDates')) {
            $field->setDescription($this->getSetting('ExplanationForEnteringDates'));
        }
        return $field;
    }
}
