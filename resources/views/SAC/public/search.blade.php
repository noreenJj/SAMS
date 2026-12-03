<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DITF Search — Find Exhibitors</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px 0; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 28px; }
        .search-bar { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .result-item { background: white; border-radius: 8px; padding: 15px; margin-bottom: 10px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .result-item:hover { box-shadow: 0 4px 8px rgba(0,0,0,0.15); }
        .badge-booth { background: #667eea; color: white; padding: 3px 10px; border-radius: 4px; font-size: 12px; }
        .badge-company { background: #17a2b8; color: white; padding: 3px 10px; border-radius: 4px; font-size: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h1><i class="glyphicon glyphicon-search"></i> DITF Search</h1>
            <p>{{ __('sac.search_subtitle') }}</p>
        </div>
    </div>

    <div class="container">
        <div class="search-bar">
            <form method="GET" action="{{ route('public.search') }}">
                <div class="input-group input-group-lg">
                    <input type="text" name="q" class="form-control" placeholder="{{ __('sac.search_placeholder') }}" value="{{ $query }}" required minlength="2" autofocus>
                    <span class="input-group-btn">
                        <button type="submit" class="btn btn-primary"><i class="glyphicon glyphicon-search"></i> Search</button>
                    </span>
                </div>
            </form>
        </div>

        @if(strlen($query) >= 2)
            <h4>Results for "{{ $query }}" ({{ $results->count() }} found)</h4>

            @forelse($results as $item)
                <div class="result-item">
                    <div class="row">
                        <div class="col-md-8">
                            <h5>
                                @if($item->type == 'BOOTH')
                                    <span class="badge-booth">BOOTH</span>
                                @else
                                    <span class="badge-company">COMPANY</span>
                                @endif
                                {{ $item->name }}
                            </h5>
                            <p class="text-muted" style="margin: 5px 0;">
                                @if($item->company)
                                    <strong>{{ $item->company }}</strong>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-4 text-right">
                            @if($item->status)
                                <span class="label label-info">{{ $item->status }}</span>
                            @endif
                            <br><br>
                            <a href="{{ route('public.map') }}" class="btn btn-sm btn-primary">
                                <i class="glyphicon glyphicon-map-marker"></i> View on Map
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="alert alert-info">
                    <i class="glyphicon glyphicon-info-sign"></i> {{ __('sac.no_results') }} "{{ $query }}"
                </div>
            @endforelse
        @else
            <div class="alert alert-info">
                <i class="glyphicon glyphicon-info-sign"></i> Andika angalau herufi 2 kutafuta.
            </div>
        @endif

        <div class="text-center" style="margin-top: 30px;">
            <a href="{{ route('public.map') }}" class="btn btn-lg btn-primary">
                <i class="glyphicon glyphicon-map-marker"></i> {{ __('sac.open_map') }}
            </a>
        </div>
    </div>
</body>
</html>