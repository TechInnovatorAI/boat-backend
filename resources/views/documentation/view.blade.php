@extends('layouts.main')
@section('page')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/keen-slider@3.1.0/dist/keen-slider.min.css" />
<style>
  md-block {
    font-family: monospace;
  }

  img {
    display: block;
    max-width: 100%;
    height: auto;
  }

  md-block>ul>li {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", "Noto Sans", Helvetica, Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji";
    font-size: 16px !important;
    line-height: 1.5;
    word-wrap: break-word !important;
  }

  md-block li+li {
    margin-top: 0.25em;
  }

  md-block>h1 {
    font-size: 1em;
    padding-bottom: 0.3em;
    font-size: 2em;
    font-weight: var(--base-text-weight-semibold, 600);
    line-height: 1.25;
    border-bottom: 1px solid hsl(210deg 18% 87%);
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", "Noto Sans", Helvetica, Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji";
  }

  md-block>h2 {
    padding-bottom: 0.3em;
    font-size: 1.5em;
    border-bottom: 1px solid hsl(210deg 18% 87%);
    margin-top: 24px;
    margin-bottom: 16px;
    font-weight: var(--base-text-weight-semibold, 600);
    line-height: 1.25;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", "Noto Sans", Helvetica, Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji";
  }

  md-block>h3 {
    font-size: 1.25em;
    margin-top: 24px;
    margin-bottom: 16px;
    font-weight: var(--base-text-weight-semibold, 600);
    line-height: 1.25;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", "Noto Sans", Helvetica, Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji";
  }

  md-block>h4 {
    font-size: 1em;
    margin-top: 24px;
    margin-bottom: 16px;
    font-weight: var(--base-text-weight-semibold, 600);
    line-height: 1.25;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", "Noto Sans", Helvetica, Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji";
  }

  md-block>h5 {
    font-size: .875em;
    margin-top: 24px;
    margin-bottom: 16px;
    font-weight: var(--base-text-weight-semibold, 600);
    line-height: 1.25;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", "Noto Sans", Helvetica, Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji";
  }

  md-block>h6 {
    font-size: .85em;
    color: #57606a;
    margin-top: 24px;
    margin-bottom: 16px;
    font-weight: var(--base-text-weight-semibold, 600);
    line-height: 1.25;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", "Noto Sans", Helvetica, Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji";
  }

  md-block>p {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", "Noto Sans", Helvetica, Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji";
    font-size: 16px;
    margin-bottom: 16px;
    line-height: 1.5;
    word-wrap: break-word !important;
    color: #24292f;
  }
</style>

<div id="page-wrapper" class="page-database">

  <div class="row">
    <div class="col-lg-12">
      <h1 class="page-header">{{ ucfirst(str_replace(".md",'',$documentation['title'])) }}</h1>
    </div>
    <!-- /.col-lg-12 -->
  </div>
  <!-- /.row -->
  <div class="row">
    <div class="col-lg-12">
      @php $ext = strtolower(pathinfo($documentation['title'], PATHINFO_EXTENSION)); @endphp
      @if($ext=='pdf')
      <div id="adobe-dc-view"></div>
      <script src="https://documentservices.adobe.com/view-sdk/viewer.js"></script>
      <script>
        var base64 = `{{ $documentation["content"]}}`;
      </script>
      <script>
        var title = `{{ $documentation["title"]}}`;
        let clientID = `{{ env('ADOBE_EMBED_CLIENT_ID') }}`;
        const blob = base64ToBlob(base64, 'application/pdf');
        const url = URL.createObjectURL(blob);
        document.addEventListener("adobe_dc_view_sdk.ready", function () {
          var adobeDCView = new AdobeDC.View({ clientId: clientID, divId: "adobe-dc-view" });
          console.log(url);
          adobeDCView.previewFile({
            content: { location: { url: url } },
            metaData: { fileName: title }
          }, { embedMode: "IN_LINE", showDownloadPDF: false, showPrintPDF: false });
        });

        function base64ToBlob(base64, type = "application/octet-stream") {
          const binStr = atob(base64);
          const len = binStr.length;
          const arr = new Uint8Array(len);
          for (let i = 0; i < len; i++) {
            arr[i] = binStr.charCodeAt(i);
          }
          return new Blob([arr], { type: type });
        }
      </script>
      @else
      <script type="module" src="https://md-block.verou.me/md-block.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/mermaid@9/dist/mermaid.js"></script>
      <md-block>
        @php
        $content =$documentation['content'];
        if(str_contains($content,"```mermaid")){
        $content = str_replace("```mermaid",'</md-block>
      <div class="mermaid">',$content);
        $content = str_replace("```","</div><md-block>",$content);
        }
        if(str_contains($content,"``` mermaid")){
        $content = str_replace("``` mermaid",'</md-block>
      <div class="mermaid text-center">',$content);
        $content = str_replace("```","</div><md-block>",$content);
        }
        preg_match_all('#\((.*?)\)#', $content, $matches);
        if(isset($matches[0]) && !empty($matches[0])){
        foreach($matches[0] as $match){
        if(strpos($match,'.png')!==false || strpos($match,'.jpg')!==false || strpos($match,'.jpeg')!==false ||
        strpos($match,'.gif')!==false){
        $filname = substr($match, 1, -1);
        $uri =
        "(".env("WORDPRESS_URI")."/documentations/imgs/{$documentation['branch']}/{$documentation['folder']}/{$filname})";
        $content = str_replace($match,$uri, $content);
        }
        }
        }
        @endphp
        {!! $content !!}
      </md-block>
      @endif
    </div>
    <!-- /.row -->

    <!-- /.col-lg-4 -->
  </div>
  <!-- /.row -->
</div>
<input type="hidden" name="_token" id="csrf_id" value="{{ csrf_token() }}">
@endsection