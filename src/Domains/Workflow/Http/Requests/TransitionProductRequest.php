<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Workflow\Http\Requests;

use Illuminate\Http\JsonResponse;
use RefactorCircus\Showroom\Domains\Product\Http\Requests\ProductRequest;
use RefactorCircus\Showroom\Domains\Product\Resources\ProductResource;
use RefactorCircus\Showroom\Domains\Workflow\Actions\TransitionProductAction;
use RefactorCircus\Showroom\Domains\Workflow\Data\TransitionProductData;
use RefactorCircus\Showroom\Domains\Workflow\Enums\Transition;
use RefactorCircus\Showroom\Support\RecordLookup;

final class TransitionProductRequest extends ProductRequest
{
    /**
     * The transition decides the ability (see `ProductPolicy::transition()`);
     * one that is no transition is asked as `update`, and validation then
     * refuses it.
     */
    public function authorize(): bool
    {
        $transition = Transition::tryFrom($this->string('transition')->toString());

        return $transition === null
            ? $this->allows('update', $this->product())
            : $this->allows('transition', $this->product(), [$transition]);
    }

    public function rules(): array
    {
        return [...TransitionProductData::rules(), ...RecordLookup::rules()];
    }

    public function persist(): JsonResponse
    {
        $product = app(TransitionProductAction::class)->execute($this->product(), TransitionProductData::fromValidated($this->validated()));

        return (new ProductResource($product))->response();
    }
}
