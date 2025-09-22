@extends('layouts.client')

@section('title', 'Chi tiết bài viết')
@section('content')
    <div class="u-s-p-y-90">
        <div class="detail-post">
            <div class="bp-detail">
                <div class="bp-detail__thumbnail">
                    <div class="aspect aspect--bg-grey aspect--1366-768">
                        <img class="aspect__img" src="{{ $post->image }}" alt="Ảnh đại diện">
                    </div>
                </div>
                <div class="bp-detail__info-wrap">
                    <div class="bp-detail__stat">
                        <span class="bp-detail__stat-wrap">
                            <span class="bp-detail__publish-date">
                                <a href="#"><span>{{ $post->created_at->format('h:i A d-m-Y') }}</span></a>
                            </span>
                        </span>
                    </div>

                    <span class="bp-detail__h1">
                        <a href="#">{{ $post->title }}</a></span>
                    <p class="bp-detail__p">{{ $post->description }}</p>
                    <div class="post-center-wrap">
                        <ul class="bp-detail__social-list">
                            <li>
                                <a class="s-fb--color" href="#"><i class="fab fa-facebook-f"></i></a>
                            </li>
                            <li>
                                <a class="s-tw--color" href="#"><i class="fab fa-twitter"></i></a>
                            </li>
                            <li>
                                <a class="s-insta--color" href="#"><i class="fab fa-instagram"></i></a>
                            </li>
                            <li>
                                <a class="s-wa--color" href="#"><i class="fab fa-whatsapp"></i></a>
                            </li>
                            <li>
                                <a class="s-gplus--color" href="#"><i class="fab fa-google-plus-g"></i></a>
                            </li>
                        </ul>
                    </div>
                    <div class="gl-l-r bp-detail__postnp">
                        <div>
                            <a href="blog-detail.html">Bài viết kế trước</a>
                        </div>
                        <div>
                            <a href="blog-detail.html">Bài viết kế sau</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--====== End - Detail Post ======-->
    <div class="u-s-p-b-60">
        <div class="d-meta">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="d-meta__comment-arena">
                            <span class="d-meta__text u-s-m-b-36">Bình luận"</span>
                            <div class="d-meta__comments u-s-m-b-30">
                                <div class="d-meta__p-comment">
                                    <div class="p-comment__wrap1">
                                        <div class="aspect aspect--square p-comment__img-wrap">

                                            <img src="{{ asset('assets/client/images/blog/avatar.jpg') }}" alt="">
                                        </div>
                                    </div>
                                    <div class="p-comment__wrap2">
                                        <span class="p-comment__author">Dayle</span>
                                        <span class="p-comment__timestamp">
                                            <a href="#">
                                                <span>25 March 2015 at 3:55pm</span></a></span>
                                        <p class="p-comment__paragraph">Lorem Ipsum is simply dummy text of the
                                            printing and typesetting industry. Lorem Ipsum has been the industry's
                                            standard dummy text ever since the 1500s, when an unknown printer took a
                                            galley of type and scrambled it to make a type specimen book.</p>

                                        <a class="p-comment__reply" href="#">Reply</a>
                                    </div>
                                </div>
                            </div>

                            <span class="d-meta__text-2 u-s-m-b-6">Bình luận cho bài viết</span>

                            <span class="d-meta__text-3 u-s-m-b-16">Địa chỉ email của bạn sẽ được ẩn đi</span>
                            <form class="respond__form">
                                <div class="respond__group">
                                    <div class="u-s-m-b-15">
                                        <label class="gl-label" for="comment">Bình luận *</label>
                                        <textarea class="text-area text-area--primary-style" id="comment"></textarea>
                                    </div>
                                </div>
                                <div>
                                    <button class="btn btn--e-brand-shadow" type="submit">Gửi bình luận</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
