<div class="table-responsive">
    @if (Browser::isDesktop())
        <table class="table">
            <thead>
                <tr>
                    @foreach ($tableHeaders as $key => $headTitle)
                        @php
                            $isActionCol = strtolower(trim($headTitle)) === 'action';
                            $headerClass = $loop->first
                                ? 'text-left sl-col'
                                : ($isActionCol ? 'text-right action-col' : 'text-center');
                        @endphp
                        <th class="{{ $headerClass }}">{{ $headTitle }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse($datas as $key=>$data)

                <tr>
                        <td class="text-left sl-col">{{ ++$key }}</td>
                        @foreach ($dataFields as $key1 => $dataField)
                            <td class="{{ $dataField['class'] ?? '' }}">
                                @if (!empty($dataField['isImage']) && $dataField['isImage'])
                                    <img src="{{ $data->{$dataField['fieldName'] ?? ''} }}"
                                        height="{{ $dataField['height'] }}" width="{{ $dataField['width'] }}" onerror="this.onerror=null;this.src='{{ imageNotFound() }}';">
                                @elseif (!empty($dataField['isArray']) && $dataField['isArray'] && empty($dataField['hasSubField']))
                                    @foreach ($data->{$dataField['fieldName'] ?? []} as $dataKey => $field)
                                        @if (!empty($dataField['isMultiDimentionArray']) && $dataField['isMultiDimentionArray'])
                                            @foreach ($field as $fieldKey => $fieldValue)
                                                <li>{{ $fieldKey }}:{{ $fieldValue }}</li>
                                            @endforeach
                                        @else
                                            <li>{{ $field }}</li>
                                        @endif
                                    @endforeach
                                @elseif(!empty($dataField['hasSubField']) && $dataField['hasSubField'])
                                    @if (!empty($dataField['isImage']) && $dataField['isImage'])
                                        <img src="{{ $data->{$dataField['fieldName']}?->{$dataField['subFieldName'] ?? ''} }}"
                                            height="{{ $dataField['height'] }}" width="{{ $dataField['width'] }}" onerror="this.onerror=null;this.src='{{ imageNotFound() }}';">
                                    @elseif(!empty($dataField['isArray']) && $dataField['isArray'])

                                        @foreach ($data->{$dataField['fieldName']} ?? [] as $dataKey => $subData)
                                            <li>{!! $subData->{$dataField['subFieldName']} !!}</li>
                                        @endforeach
                                    @else
                                        {{ $data->{$dataField['fieldName']}?->{$dataField['subFieldName'] ?? ''} }}
                                    @endif
                                @else
                                    {{ $data->{$dataField['fieldName'] ?? ''} }}
                                @endif
                            </td>
                        @endforeach
                        @if ($data->hasRoute)
                            <td class="text-right action-col">
                                {{-- @foreach ($data->routes as $routeKey => $routeInfo)
                                    <a href="{{ $routeInfo['route'] ?? null }}"
                                        title="{{ $routeInfo['title'] ?? null }}"
                                        class="btn btn-sm btn-icon {{ $routeInfo['class'] ?? null }}">
                                        @if (!is_null($routeInfo['icon'] ?? null))
                                            <i data-feather='{{ $routeInfo['icon'] ?? null }}'></i>
                                        @endif
                                        @if (!is_null($routeInfo['text'] ?? null))
                                            {{ $routeInfo['text'] ?? null }}
                                        @endif
                                    </a>
                                @endforeach --}}
                                  @foreach ($data->routes as $routeKey => $routeInfo)
                                    <a href="{{ $routeInfo['route'] ?? null }}"
                                        title="{{ $routeInfo['title'] ?? null }}"
                                        class="btn btn-sm btn-icon {{ $routeInfo['class'] ?? '' }} {{ $routeInfo['modal'] ?? false ? 'btn_modal' : '' }}"
                                        @if (($routeInfo['icon'] ?? '') === 'eye') target="_blank" @endif>

                                        @if (!is_null($routeInfo['icon'] ?? null))
                                            <i data-feather='{{ $routeInfo['icon'] ?? null }}'></i>
                                        @endif
                                        @if (!is_null($routeInfo['text'] ?? null))
                                            {{ $routeInfo['text'] ?? null }}
                                        @endif
                                    </a>
                                @endforeach
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <th colspan="{{ count($tableHeaders) }}" class="text-center text-danger "> No Data Available </th>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @else
        <table class="table">
            <tbody>
                @forelse($datas as $key=>$data)
                    @php
                        $rowClass = rowClass($key);
                    @endphp
                    @foreach ($tableHeaders as $key1 => $dataHeader)
                        <tr class="{!! $rowClass !!}">
                            <th class="text-left">{{ $dataHeader }}</th>
                            @if ($key1 != 0 && $key1 != count($tableHeaders) - 1)
                                <td class="{{ $dataFields[$key1 - 1]['class'] ?? '' }}">
                                    @if (!empty($dataFields[$key1 - 1]['isImage']) && $dataFields[$key1 - 1]['isImage'])
                                        <img src="{{ $data->{$dataFields[$key1 - 1]['fieldName'] ?? ''} }}"
                                            height="{{ $dataFields[$key1 - 1]['height'] }}"
                                            width="{{ $dataFields[$key1 - 1]['width'] }}" onerror="this.onerror=null;this.src='{{ imageNotFound() }}';">
                                    @elseif(
                                        !empty($dataFields[$key1 - 1]['isArray']) &&
                                            $dataFields[$key1 - 1]['isArray'] &&
                                            empty($dataFields[$key1 - 1]['hasSubField']))
                                        @foreach ($data->{$dataFields[$key1 - 1]['fieldName'] ?? []} as $arrayKey => $arrayValue)
                                            @if (!empty($dataFields[$key1 - 1]['isMultiDimentionArray']) && $dataFields[$key1 - 1]['isMultiDimentionArray'])
                                                @foreach ($arrayValue as $multiArrayKey => $multiArrayValue)
                                                    <li>{{ $multiArrayKey }}:{{ $multiArrayValue }}</li>
                                                @endforeach
                                            @else
                                                <li>{{ $arrayValue }}</li>
                                            @endif
                                        @endforeach
                                    @elseif(!empty($dataFields[$key1 - 1]['hasSubField']) && $dataFields[$key1 - 1]['hasSubField'])
                                        {{ $data->{$dataFields[$key1 - 1]['fieldName']}?->{$dataFields[$key1 - 1]['subFieldName'] ?? ''} }}
                                    @else
                                        {{ $data->{$dataFields[$key1 - 1]['fieldName'] ?? ''} }}
                                    @endif
                                </td>
                            @elseif($key1 == 0)
                                <td class="text-left sl-col">{{ ++$key }}</td>
                            @elseif($key1 == count($tableHeaders) - 1)
                                <td class="text-center">
                                @if($data->hasRoute)
                                    {{-- @foreach ($data->routes as $routeKey => $routeInfo)
                                        <a href="{{ $routeInfo['route'] ?? null }}"
                                            title="{{ $routeInfo['title'] ?? null }}"
                                            class="btn btn-sm btn-icon {{ $routeInfo['class'] ?? null }}">
                                            @if (!is_null($routeInfo['icon'] ?? null))
                                                <i data-feather='{{ $routeInfo['icon'] ?? null }}'></i>
                                            @endif
                                            @if (!is_null($routeInfo['text'] ?? null))
                                                {{ $routeInfo['text'] ?? null }}
                                            @endif
                                        </a>
                                    @endforeach --}}

                                    @foreach ($data->routes as $routeKey => $routeInfo)
                                            <a href="{{ $routeInfo['route'] ?? null }}"
                                                title="{{ $routeInfo['title'] ?? null }}"
                                                class="btn btn-sm btn-icon {{ $routeInfo['class'] ?? '' }} {{ $routeInfo['modal'] ?? false ? 'btn_modal' : '' }}"
                                                @if (($routeInfo['icon'] ?? '') === 'eye') target="_blank" @endif>

                                                @if (!is_null($routeInfo['icon'] ?? null))
                                                    <i data-feather='{{ $routeInfo['icon'] ?? null }}'></i>
                                                @endif
                                                @if (!is_null($routeInfo['text'] ?? null))
                                                    {{ $routeInfo['text'] ?? null }}
                                                @endif
                                            </a>
                                        @endforeach
                                @endif
                                </td>
                            @endif
                        </tr>
                    @endforeach
                @empty
                    <tr>
                        <th colspan="2" class="text-center text-danger "> No Data Available </th>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @endif
</div>

@push('js')
    <script>
        $(document).ready(function() {
            feather.replace();
        });
    </script>
@endpush
