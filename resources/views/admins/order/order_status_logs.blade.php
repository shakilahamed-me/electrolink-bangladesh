<!-- Modal -->
<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title" id="exampleModalLabel">Order Status Logs</h3>
        </div>

        <div class="modal-body">
            <form action="{{ route('admin.order.changeStatus') }}" method="post" id="ajax_form" class="row">
                @csrf
                <input type="hidden" name="order_id" value="{{ $orderInfo->id }}">

                <div class="form-group col-md-12 col-sm-12 col-lg-6">
                    <strong>Track Url</strong>
                    <input type="text" class="form-control custom-input" name="track_url"
                        placeholder="Write track url" id="track_url" />
                </div>
                <div class="form-group col-md-12 col-sm-12 col-lg-6">
                    <strong>Order Status </strong>
                    <select class="form-control custom-input" name="order_status_id" required>
                        <option value="">--Select A Status--</option>
                        @foreach ($statusList as $key => $statusInfo)
                            <option value="{{ $statusInfo->id }}">{{ $statusInfo->office_label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-12">
                    <strong>Note</strong>
                    <textarea rows="4" class="form-control custom-input" name="note" id="note" placeholder="Write Note If Any"></textarea>
                </div>

                <div class="col-12 text-right">
                    <button type="submit" class="btn btn-primary " id="save-btn" type="submit">Save changes</button>
                </div>
            </form>
            <div class="row mt-1">
                <div class="col-12">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="text-center">Sl/No</th>
                                <th class="text-center">Date & Time</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Track Url</th>
                                <th class="text-center">Note</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orderInfo->getAllStatusLogs()->get() as $key => $statusInfo)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td class="text-center">{{ $statusInfo->date_time }}</td>
                                    <td class="text-center">
                                        <span class="badge" style="background-color: {{ $statusInfo->bg_color }};color:{{ $statusInfo->font_color }};">{{ $statusInfo->office_label }}</span>
                                    </td>
                                    <td>
                                        @if (!is_null($statusInfo->track_url))
                                            <a href="{{ $statusInfo->track_url}}" target="_blank">{{ $statusInfo->track_url}}</a>
                                        @endif
                                    </td>
                                    <td>{{ $statusInfo->note }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary close-modal" data-dismiss="modal"
                aria-label="Close">Close</button>
        </div>

    </div>
</div>
