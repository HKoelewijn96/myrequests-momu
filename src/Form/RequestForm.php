<?php
namespace MyRequests\Form;

use Laminas\Form\Form;
use Laminas\Form\Element;

class RequestForm extends Form
{
    public function init()
    {
        $this->add([
            'name' => 'name',
            'type' => Element\Text::class,
            'options' => ['label' => 'Your name'],
            'attributes' => [
                'id' => 'myreq-name',
                'required' => true,
                'placeholder' => 'First and last name',
            ],
        ]);

        $this->add([
            'name' => 'email',
            'type' => Element\Email::class,
            'options' => ['label' => 'Your email'],
            'attributes' => [
                'id' => 'myreq-email',
                'required' => true,
                'placeholder' => 'name@example.com',
            ],
        ]);

        $this->add([
            'name' => 'affiliation',
            'type' => Element\Text::class,
            'options' => ['label' => 'Affiliation'],
            'attributes' => [
                'id' => 'myreq-affiliation',
                'placeholder' => 'e.g. KASK, University of Antwerp, freelance designer, hobbyist',
            ],
        ]);

        // Combined preferred-time field. Replaces the old date picker + slot dropdown.
        // The placeholder communicates the library's opening hours (configurable in admin).
        $this->add([
            'name' => 'preferred_time',
            'type' => Element\Textarea::class,
            'options' => ['label' => 'Preferred time'],
            'attributes' => [
                'id' => 'myreq-preferred-time',
                'required' => true,
                'rows' => 3,
                'placeholder' => "Wednesday — Thursday — Friday: 13.00–17.00\nSaturday (1st of the month): 10.00–17.00",
            ],
        ]);

        $this->add([
            'name' => 'purpose',
            'type' => Element\Textarea::class,
            'options' => ['label' => 'Purpose of consultation'],
            'attributes' => [
                'id' => 'myreq-purpose',
                'required' => true,
                'rows' => 6,
            ],
        ]);

        // Optional checkbox at the end (visibility controlled by admin setting)
        $this->add([
            'name' => 'extra_checkbox',
            'type' => Element\Checkbox::class,
            'options' => [
                'label' => 'Would you like to expand this request with complementary books from the library?',
            ],
            'attributes' => [
                'id' => 'myreq-extra-checkbox',
            ],
        ]);

        $this->add([
            'name' => 'submit',
            'type' => Element\Submit::class,
            'attributes' => [
                'value' => 'Send request',
                'class' => 'button',
                'id'    => 'myreq-submit-btn',
            ],
        ]);

        $inputFilter = $this->getInputFilter();
        $inputFilter->add(['name' => 'name', 'required' => true, 'filters' => [['name' => 'StringTrim']]]);
        $inputFilter->add(['name' => 'email', 'required' => true, 'validators' => [['name' => 'EmailAddress']]]);
        $inputFilter->add(['name' => 'affiliation', 'required' => false, 'filters' => [['name' => 'StringTrim']]]);
        $inputFilter->add(['name' => 'preferred_time', 'required' => true, 'filters' => [['name' => 'StringTrim']]]);
        $inputFilter->add(['name' => 'purpose', 'required' => true, 'filters' => [['name' => 'StringTrim']]]);
        $inputFilter->add(['name' => 'extra_checkbox', 'required' => false]);
    }
}
