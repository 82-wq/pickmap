<style>
    .google-inp {
        background: #fff;
        display: flex;
        outline: none;
        border: 1px solid #dfe1e5;
        box-shadow: none;
        border-radius: 24px;
        z-index: 3;
        height: 44px;
        margin: 0 auto;
        width: 100%;
        max-width: 584px;
        padding-right: 50px;
        padding-left: 50px;
        transition: all 0.75s ease;
    }

    .google-inp:hover {
        outline: none;
        background-color: #fff;
        box-shadow: 0 1px 6px rgb(32 33 36 / 28%);
        border-color: rgba(223, 225, 229, 0);
    }

    .google-inp:focus {
        outline: none;
        background-color: #fff;
        box-shadow: 0 1px 6px rgb(32 33 36 / 28%);
        border-color: rgba(223, 225, 229, 0);
    }

    .google-form button {
        outline: none;
        border: none;
    }

    .google-form button svg {
        display: block;
        height: 25px;
        width: 25px;
        position: absolute;
        top: 10px;
        left: 14px;
    }

    .google-form-btn {
        background-color: #f8f9fa;
        border: 1px solid #f8f9fa;
        border-radius: 4px;
        color: #3c4043;
        font-family: arial, sans-serif;
        font-size: 14px;
        margin: 11px 4px;
        padding: 0 16px;
        line-height: 27px;
        height: 36px;
        min-width: 54px;
        text-align: center;
        cursor: pointer;
        user-select: none;
    }
    .google-form-link{
        color: #3c4043;
    }
</style>
<div class="modal fade"
     id="googleModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pb-4">
                <div class="p-5">
                    <div class="m-auto d-block">
                        <img src="{{ asset('assets/panel/images/brands/google.png') }}" alt="google" class="d-block m-auto" width="272" height="92">
                        <form action="https://www.google.com/search" method="get" class="google-form" style="padding: 20px;" target="_blank">
                            <div class="search-box position-relative">
                                <input type="text" name="q" id="search" class="google-inp" autocomplete="on" required>
                                <button type="button">
                                    <svg focusable="false" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                        <path style="fill:#9aa0a6"
                                              d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"></path>
                                    </svg>
                                </button>
                            </div>
                            <div class="">
                                <center>
                                    <button class="google-form-btn" name="btnK" type="submit">
                                        Google Search
                                    </button>
                                    <button class="google-form-btn"
                                            value="Google Search"
                                            aria-label="Google Search"
                                            name="btnK" type="button">
                                        <a href="https://www.google.com/doodles"
                                           class="google-form-link">
                                            I'm Feeling Lucky
                                        </a>
                                    </button>

                                </center>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>