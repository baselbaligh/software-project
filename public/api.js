/* ==========================================================
   COURTLY - API FETCH WRAPPER          Owner: Youssef
   Handles JSON requests, session cookies, and error parsing.
   ========================================================== */

const api = {
  onUnauthorized: null,

  async request(method, url, body) {
    const options = {
      method,
      credentials: "same-origin",
      headers: { "Accept": "application/json" }
    };
    if (body !== undefined) {
      options.headers["Content-Type"] = "application/json";
      options.body = JSON.stringify(body);
    }

    const res = await fetch(url, options);
    let data = {};
    try {
      data = await res.json();
    } catch (e) {
      data = {};
    }

    if (!res.ok) {
      const err = new Error(data.error || `Request failed (${res.status})`);
      err.status = res.status;
      err.errors = Array.isArray(data.errors) ? data.errors : [];
      const isAuthEndpoint = url.startsWith("/api/login") || url.startsWith("/api/register");
      if (res.status === 401 && !isAuthEndpoint && typeof api.onUnauthorized === "function") {
        api.onUnauthorized(err);
      }
      throw err;
    }

    return data;
  },

  get(url)        { return this.request("GET", url); },
  post(url, body) { return this.request("POST", url, body); },
  put(url, body)  { return this.request("PUT", url, body); },
  del(url)        { return this.request("DELETE", url); }
};
