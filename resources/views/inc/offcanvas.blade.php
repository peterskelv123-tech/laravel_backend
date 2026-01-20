<!-- Modal for Session -->

    <div class="modal fade" id="session" tabindex="-1" aria-labelledby="session" data-bs-keyboard="false"
        aria-hidden="true">
        <!-- Scrollable modal -->

        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('session.store') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="staticBackdropLabel2">Session
                        </h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="text" required name="session" autocomplete="off" class="form-control"
                            id="session" placeholder="Add a new Session...">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save
                            Changes</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
<!-- Modal for Class -->
    <div class="modal fade" id="class" tabindex="-1" aria-labelledby="class" data-bs-keyboard="false"
        aria-hidden="true">
        <!-- Scrollable modal -->

        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('class.store') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="staticBackdropLabel2">Class
                        </h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="text" required name="class" autocomplete="off" class="form-control"
                            id="class" placeholder="Add a new Class...">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save
                            Changes</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
<!-- Modal for ClSubjectass -->
    <div class="modal fade" id="subject" tabindex="-1" aria-labelledby="subject" data-bs-keyboard="false"
        aria-hidden="true">
        <!-- Scrollable modal -->

        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('subject.store') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="staticBackdropLabel2">Subject</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                <input type="text" required name="subject" autocomplete="off" class="form-control"
                                    id="subject" placeholder="Add a new subject...">
                            </div>
                        </div><br>
                        <div class="row">
                            <div class="col-12">
                                <select name="type" class="form-control" id="type">
                                    <option value="">Select a type</option>
                                    <option value="Secondary">Secondary</option>
                                    <option value="Junior">Junior</option>
                                    <option value="Basic">Basic</option>
                                </select>
                            </div>
                        </div><br>
                        <div class="row" id="dept" style="display:none;">
                            <div class="col-12">
                                <select name="dept" class="form-control">
                                    <option value="">Select a Department</option>
                                    <option value="Commercial">Commercial</option>
                                    <option value="Art">Art</option>
                                    <option value="Science">Science</option>
                                    <option value="General">General</option>
                                </select>
                            </div>


                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save
                            Changes</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

<!-- end Modal -->