<?php

namespace App\DTO;

use App\Entity\AdoptionRequest;
use App\Entity\CatListing;
use App\Entity\User;

class AdoptionRequestSummary
{
    public function __construct(
        public readonly AdoptionRequest $request,
        public readonly User            $user,
        public readonly CatListing      $cat,
    ) {}
}
