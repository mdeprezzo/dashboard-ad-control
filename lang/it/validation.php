<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted' => 'Il campo :attribute deve essere accettato.',
    'accepted_if' => 'Il campo :attribute deve essere accettato quando :other è :value.',
    'active_url' => 'Non è un URL valido.',
    'after' => 'Deve essere una data successiva al :date.',
    'after_or_equal' => 'Deve essere una data successiva o uguale al :date.',
    'alpha' => 'Può contenere solo lettere.',
    'alpha_dash' => 'Può contenere solo lettere, numeri e trattini.',
    'alpha_num' => 'Può contenere solo lettere e numeri.',
    'array' => 'Deve essere un array.',
    'ascii' => 'Il campo :attribute deve contenere solo simboli e caratteri alfanumerici a byte singolo.',
    'before' => 'Deve essere una data precedente al :date.',
    'before_or_equal' => 'Deve essere una data precedente o uguale al :date.',
    'between' => [
        'array' => 'Deve contenere tra :min e :max elementi.',
        'file' => 'Deve essere compreso tra :min e :max kilobytes.',
        'numeric' => 'Deve essere compreso tra :min e :max.',
        'string' => 'Deve essere compreso tra :min e :max caratteri.',
    ],
    'boolean' => 'Deve essere vero o falso.',
    'confirmed' => 'Il valore di conferma non corrisponde.',
    'current_password' => 'Password non valida.',
    'date' => 'Non è una data valida.',
    'date_equals' => 'La data deve essere uguale al :date.',
    'date_format' => 'La data non è nel formato :format.',
    'decimal' => 'Il campo :attribute deve avere :decimal cifre decimali.',
    'declined' => 'Deve essere rifiutato.',
    'declined_if' => 'Deve essere rifiutato quando :other è :value.',
    'different' => 'Deve essere diverso da :other.',
    'digits' => 'Deve essere di :digits cifre.',
    'digits_between' => 'Deve essere compreso tra :min e :max cifre.',
    'dimensions' => 'Immagine con dimensioni non valide.',
    'distinct' => 'Questo valore esiste già.',
    'doesnt_end_with' => 'Il campo :attribute non deve finire con uno dei seguenti valori: :values.',
    'doesnt_start_with' => 'Il campo :attribute non deve iniziare con uno dei seguenti valori: :values.',
    'email' => 'Deve essere un indirizzo email valido.',
    'ends_with' => 'Deve terminare con uno dei seguenti valori: :values.',
    'enum' => 'Il valore selezionato non è valido.',
    'exists' => 'Il valore non è valido.',
    'file' => 'Deve essere un file.',
    'filled' => 'Deve contenere un valore.',
    'gt' => [
        'array' => 'Deve contenere più di :value elementi.',
        'file' => 'Deve essere maggiore di :value kilobytes.',
        'numeric' => 'Deve essere maggiore di :value.',
        'string' => 'Deve contenere più di :value caratteri.',
    ],
    'gte' => [
        'array' => 'Deve contenere almeno :value elementi.',
        'file' => 'Deve essere maggiore o uguale a :value kilobytes.',
        'numeric' => 'Deve essere uguale o maggiore a :value.',
        'string' => 'Deve contenere almeno :value caratteri.',
    ],
    'image' => "Deve essere un'immagine.",
    'in' => 'Il campo :attribute può contenere solo uno dei seguenti valori: :values. ',
    'in_array' => 'Non esiste in :other.',
    'integer' => 'Deve essere un numero intero.',
    'ip' => 'Deve essere un indirizzo IP valido.',
    'ipv4' => 'Deve essere un indirizzo IPv4 valido.',
    'ipv6' => 'Deve essere un indirizzo IPv6 valido.',
    'json' => 'Deve essere una stringa JSON valida.',
    'lowercase' => 'Il campo :attribute deve essere in formato minuscolo.',
    'lt' => [
        'array' => 'Deve contenere meno di :value elementi.',
        'file' => 'Deve essere inferiore a :value kilobytes.',
        'numeric' => 'Deve essere inferiore a :value.',
        'string' => 'Deve contenere meno di :value caratteri.',
    ],
    'lte' => [
        'array' => 'Deve contenere massimo :value elementi.',
        'file' => 'Deve essere inferiore o uguale a :value kilobytes.',
        'numeric' => 'Deve essere inferiore o uguale a :value.',
        'string' => 'Deve contenere massimo :value caratteri.',
    ],
    'mac_address' => 'Il valore deve essere un indirizzo MAC valido.',
    'max' => [
        'array' => 'Non può contenere più di :max elementi.',
        'file' => 'Non può essere superiore a :max kilobytes.',
        'numeric' => 'Non può essere superiore a :max.',
        'string' => 'Non può contenere più di :max caratteri.',
    ],
    'max_digits' => 'Il campo :attribute non deve avere più di :max cifre.',
    'mimes' => 'Deve essere del tipo: :values.',
    'mimetypes' => 'Deve essere del tipo: :values.',
    'min' => [
        'array' => 'Deve contenere minimo :min elementi.',
        'file' => 'Deve essere minimo :min kilobytes.',
        'numeric' => 'Deve essere minimo :min.',
        'string' => 'Deve contenere minimo :min caratteri.',
    ],
    'min_digits' => 'Il campo :attribute deve avere almeno :min cifre.',
    'missing' => 'Il campo :attribute deve essere mancante.',
    'missing_if' => 'Il campo :attribute deve essere mancante quando :other è :value.',
    'missing_unless' => 'Il campo :attribute deve essere mancante a meno che :other non sia :value.',
    'missing_with' => 'Il campo :attribute deve essere mancante quando :values è presente.',
    'missing_with_all' => 'Il campo :attribute deve essere mancante quando :values sono presenti.',
    'multiple_of' => 'Deve essere un multiplo di :value',
    'not_in' => 'Valore non valido.',
    'not_regex' => 'Il formato del campo :attribute non è valido.',
    'numeric' => 'Il campo :attribute deve essere un numero.',
    'password' => [
        'letters' => 'Il campo :attribute deve contenere almeno una lettera.',
        'mixed' => 'Il campo :attribute deve contenere almeno una lettera maiuscola e minuscola.',
        'numbers' => 'Il campo :attribute deve contenere almeno un numero.',
        'symbols' => 'Il campo :attribute deve contenere almeno un simbolo.',
        'uncompromised' => 'Il campo :attribute has appeared in a data leak. Please choose a different :attribute.',
    ],
    'present' => 'Il campo :attribute deve essere presente.',
    'prohibited' => 'Il campo :attribute è vietato.',
    'prohibited_if' => 'Il campo :attribute è vietato quando :other è :value.',
    'prohibited_unless' => 'Il campo :attribute è vietato a meno che :other non sia presente in :values.',
    'prohibits' => 'Il campo :attribute vieta a :other di essere presente.',
    'regex' => 'Il campo :attribute non ha un formato valido.',
    'required' => 'Il campo :attribute è obbligatorio.',
    'required_array_keys' => 'Il campo :attribute deve contenere voci per: :values.',
    'required_if' => 'Il campo :attribute è richiesto quando :other è :value.',
    'required_if_accepted' => 'Il campo :attribute è obbligatorio quando :other è accettato.',
    'required_unless' => 'Il campo :attribute è richiesto a meno che :other sia in :values.',
    'required_with' => 'Il campo :attribute è obbligatorio quando :values è presente.',
    'required_with_all' => 'Il campo :attribute è obbligatorio quando :values sono presenti.',
    'required_without' => 'Il campo :attribute è obbligatorio quando :values non è presente.',
    'required_without_all' => 'Il campo :attribute è obbligatorio quando uno di questi :values sono presenti.',
    'same' => 'Il campo :attribute deve coincidere con :other.',
    'size' => [
        'array' => 'Il campo :attribute deve contenere almeno :size elementi.',
        'file' => 'Il campo :attribute deve pesare :size kilobytes.',
        'numeric' => 'Il campo :attribute deve essere :size.',
        'string' => 'Il campo :attribute deve essere composto da :size caratteri.',
    ],
    'starts_with' => 'Il campo :attribute deve iniziare con uno dei seguenti valori: :values.',
    'string' => 'Il campo :attribute deve essere una stringa.',
    'timezone' => 'Il campo :attribute deve essere un fuso orario valido.',
    'unique' => 'Il campo :attribute è stato già utilizzato.',
    'uploaded' => ':attribute impossibile da caricare.',
    'uppercase' => 'Il campo :attribute deve essere in maiuscolo.',
    'url' => 'Il campo :attribute deve essere un URL valido.',
    'ulid' => 'Il campo :attribute deve essere un ULID valido.',
    'uuid' => 'Il campo :attribute deve essere un UUID valido.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [
        'invoice_data.vat_number' => 'Partita IVA',
        'invoice_data.fiscal_code' => 'Codice Fiscale',
        'invoice_data.sdi' => 'SDI',
        'invoice_data.iban' => 'IBAN',
        'sender.social_security_fund_percentage' => 'Aliquota contributi previdenziali',
        'sender.social_security_fund' => 'Tipo cassa per contributi previdenziali',
        'receiver.vat' => 'Partita IVA',
        'receiver.fiscal_code' => 'Codice Fiscale',
        'receiver.sdi' => 'SDI',
    ],

];
