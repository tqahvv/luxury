<div class="rev-f1__review">
    @foreach ($product->reviews as $review)
        <div class="review-o u-s-m-b-15">
            <div class="review-o__info u-s-m-b-8">

                <span class="review-o__name">{{ $review->user->name }}</span>

                <span class="review-o__date">{{ $review->created_at->format('h:i A d-m-Y') }}</span>
            </div>
            <div class="review-o__rating gl-rating-style u-s-m-b-8">
                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                    class="fas fa-star"></i><i class="far fa-star"></i>

                <span>(4)</span>
            </div>
            <p class="review-o__text">
                {{ $review->comment }}
            </p>
        </div>
    @endforeach
</div>
