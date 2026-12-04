<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Workflow\Mcp\Requests;

use Laravel\Mcp\ResponseFactory;
use RefactorCircus\Showroom\Domains\Product\Mcp\Requests\ProductRequest;
use RefactorCircus\Showroom\Domains\Product\Resources\ProductResource;
use RefactorCircus\Showroom\Domains\Workflow\Actions\TransitionProductAction;
use RefactorCircus\Showroom\Domains\Workflow\Data\TransitionProductData;
use RefactorCircus\Showroom\Domains\Workflow\Enums\Transition;
use RefactorCircus\Showroom\Support\RecordLookup;

final class TransitionProductMcpRequest extends ProductRequest
{
    /**
     * The transition decides the ability (see `ProductPolicy::transition()`);
     * one that is no transition is asked as `update`, and validation then
     * refuses it.
     */
    protected function authorize(): bool
    {
        $value = $this->get('transition');
        $transition = is_string($value) ? Transition::tryFrom($value) : null;

        return $transition === null
            ? $this->allows('update', $this->product())
            : $this->allows('transition', $this->product(), [$transition]);
    }

    protected function rules(): array
    {
        return [
            'product' => ['required', 'string', 'max:191'],
            ...RecordLookup::rules(),
        ] + TransitionProductData::rules();
    }

    protected function handle(array $validated): ResponseFactory
    {
        $product = app(TransitionProductAction::class)->execute($this->product(), TransitionProductData::fromValidated($validated));

        return (new ProductResource($product))->toStructuredResponse();
    }
}
