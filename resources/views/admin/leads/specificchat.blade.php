
                        <div class="chat-conversation p-3 p-lg-4" id="chat-conversation" data-simplebar>
                            <ul class="list-unstyled chat-conversation-list" id="users-conversation">
                                @if(!empty($conversation))
                                    @foreach($conversation as $key => $item)
                                        @if($item['eventType'] != 'ticket')
                                            @php
                                                $class = ($item['eventType'] != 'message' || (isset($item['owner']) && $item['owner'] == true)) ? 'right' : 'left';
                                            @endphp
                                            <li class="chat-list {{ $class }}" id="{{ $key }}">
                                                @if($class == 'right')
                                                    <div class="chat-avatar">
                                                        <img style="background: black; width: 69px; height: 47px;" src="https://crm.unificars.com/admin/images/Taca-logo.png" alt="">
                                                    </div>
                                                @endif
                                                <div class="conversation-list">
                                                    <div class="user-chat-content">
                                                        <div class="ctext-wrap">
                                                            <div class="ctext-wrap-content" id="1">
                                                                <p class="mb-0 ctext-content">{{ $item['finalText'] ?? ($item['text'] ?? 'no Message') }}</p>
                                                            </div>
                                                            <div class="dropdown align-self-start message-box-drop">
                                                                <a class="dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                    <i class="ri-more-2-fill"></i>
                                                                </a>
                                                                <div class="dropdown-menu">
                                                                    <a class="dropdown-item reply-message" href="#"><i class="ri-reply-line me-2 text-muted align-bottom"></i>Reply</a>
                                                                    <a class="dropdown-item" href="#"><i class="ri-share-line me-2 text-muted align-bottom"></i>Forward</a>
                                                                    <a class="dropdown-item copy-message" href="#"><i class="ri-file-copy-line me-2 text-muted align-bottom"></i>Copy</a>
                                                                    <a class="dropdown-item" href="#"><i class="ri-bookmark-line me-2 text-muted align-bottom"></i>Bookmark</a>
                                                                    <a class="dropdown-item delete-item" href="#"><i class="ri-delete-bin-5-line me-2 text-muted align-bottom"></i>Delete</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="conversation-name">
                                                            <span class="d-none name">Lisa Parker</span>
                                                            <small class="text-muted time">{{ $item['created'] }}</small>
                                                            <span class="text-success check-message-icon"><i class="bx bx-check-double"></i></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                        @endif
                                    @endforeach
                                @endif
                            </ul>
                        </div>
                    
                  