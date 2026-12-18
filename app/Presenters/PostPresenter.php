<?php

namespace App\Presenters;

use App\Transformers\PostTransformer;
use League\Fractal\TransformerAbstract;
use Prettus\Repository\Presenter\FractalPresenter;

/**
 * Class PostPresenter.
 */
class PostPresenter extends FractalPresenter
{
    /**
     * Transformer
     *
     * @return TransformerAbstract
     */
    public function getTransformer()
    {
        return new PostTransformer;
    }
}
