<?php

namespace App\Models\Suite;

/**
 * Tipo di documento richiesto da un task della suite (obbligatorio o no, per fase).
 */
class SuiteDocumentRequirement extends SuiteModel
{
    protected $table = 'document_requirements';
}
