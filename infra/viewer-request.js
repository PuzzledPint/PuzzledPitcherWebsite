// CloudFront Function for the viewer request event. Runtime:
// cloudfront-js-2.0. See docs/design.md, CloudFront Function.
//
// 1. Redirect every host name other than the canonical one (www names and
//    the spelling variants) to https://puzzledpitcher.org, keeping the path.
// 2. Map a folder address to its index.html. Jekyll writes about.md to
//    about/index.html, and CloudFront applies its default root object only
//    to "/", so without this step /about/ returns 404.
var CANONICAL_HOST = "puzzledpitcher.org";

function handler(event) {
  var request = event.request;
  var host = request.headers.host ? request.headers.host.value : "";

  // Send www and spelling-variant domains to the canonical address. The
  // redirect drops any query string. The site has no pages that use one.
  if (host !== CANONICAL_HOST) {
    return {
      statusCode: 301,
      statusDescription: "Moved Permanently",
      headers: {
        location: { value: "https://" + CANONICAL_HOST + request.uri }
      }
    };
  }

  // Map /about/ and /about to /about/index.html. A path whose last part has
  // a dot (main.css, favicon.svg) is a file and passes through unchanged.
  var uri = request.uri;
  var lastPart = uri.substring(uri.lastIndexOf("/") + 1);
  if (uri.endsWith("/")) {
    request.uri = uri + "index.html";
  } else if (lastPart.indexOf(".") === -1) {
    request.uri = uri + "/index.html";
  }
  return request;
}
