                                        
                                            @if(count($notification) > 0)
                                            @foreach($notification  as $info)
                                            <li>
                                                <div class="d-flex">
                                                    <div class="flex-shrink-0 avatar-xxs text-muted">
                                                        <i class="ri-question-answer-line"></i>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <h6 class="mb-0">Notified for Document</h6>
                                                        <small class="text-muted">{{date(' d M Y h:i:s a ',strtotime($info->created_at))}}</small>
                                                    </div>
                                                </div>
                                            </li>
                                            @endforeach()
                                            @else 
                                            <li>
                                                <div class="d-flex">
                                                    <div class="flex-shrink-0 avatar-xxs text-muted">
                                                        <i class="ri-question-answer-line"></i>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <h6 class="mb-0">Not Notified Yet</h6>
                                                    </div>
                                                </div>
                                            </li>
                                            @endif()