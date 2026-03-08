<?php

namespace Modules\Core\Repositories;

abstract class Repository {
    protected int $cacheTtl = 3600;
}
