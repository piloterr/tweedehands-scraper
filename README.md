<p align="center">
  <a href="https://www.piloterr.com"><img src="images/banner.png" alt="2dehands Scraper API by Piloterr – scrape 2dehands data as JSON" width="100%"></a>
</p>

# 2dehands Scraper API

[![Discord](https://img.shields.io/badge/Discord-Join%20the%20community-5865F2?logo=discord&logoColor=white)](https://discord.gg/CFj3ph8aHU) [![Get API key](https://img.shields.io/badge/Piloterr-Get%20a%20free%20API%20key-111827)](https://app.piloterr.com) [![API docs](https://img.shields.io/badge/Docs-OpenAPI-0EA5E9)](https://app.piloterr.com/openapi) [![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

The **Piloterr 2dehands Scraper API** lets you extract public data from 2dehands as **clean, structured JSON** — no proxies, headless browsers or HTML parsing to maintain. Endpoints available in production:

- **2dehands Ad API** — Read one 2dehands ad, including its price, location, date, description, images, and seller.
- **2dehands Search API** — List 2dehands classifieds for a keyword or a search URL, with price, location, and the date the card shows.

Use it for listing monitoring, price benchmarks, stock sourcing or market analytics on second-hand and vehicle marketplaces.

| Endpoint | Path | Credits | What you get |
|---|---|---|---|
| [2dehands Ad API](#2dehands-ad-api) | `/v2/tweedehands/ad` | 200 | Read one 2dehands ad, including its price, location, date, description, images, and seller. |
| [2dehands Search API](#2dehands-search-api) | `/v2/tweedehands/search` | 200 | List 2dehands classifieds for a keyword or a search URL, with price, location, and the date the card shows. |

## Table of contents

- [How it works](#how-it-works)
- [2dehands Ad API](#2dehands-ad-api)
- [2dehands Search API](#2dehands-search-api)
- [Code examples in other languages](#code-examples-in-other-languages)
- [Practical use cases](#practical-use-cases)
- [Why Piloterr?](#why-piloterr)
- [FAQ](#faq)
- [Official SDKs](#official-sdks)
- [Related scrapers](#related-scrapers)
- [Support](#support)

## How it works

1. **Create a free Piloterr account** and copy your API key from the [dashboard](https://app.piloterr.com).
2. **Send a `GET` (or `POST`) request** to `https://api.piloterr.com/v2/...` with the header `x-api-key: YOUR_API_KEY`.
3. **Receive structured JSON** — Piloterr handles rendering, proxies, retries and parsing.

```bash
export PILOTERR_API_KEY="your-api-key"
pip install requests        # Python
# TypeScript: Node.js 18+ (native fetch), run with `npx tsx file.ts`
```

> Every endpoint accepts both `GET` (query string) and `POST` (JSON body with the same fields).

## 2dehands Ad API

Read one 2dehands ad, including its price, location, date, description, images, and seller.

`GET | POST https://api.piloterr.com/v2/tweedehands/ad` · **200 credits per request** · [Full reference](https://app.piloterr.com/openapi)

### Request parameters

| Parameter | Type | Required | Description |
|---|---|---|---|
| `query` | string | ✅ | 2dehands ad URL. |

### Python example

```python
import json
import os
import requests

response = requests.get(
    "https://api.piloterr.com/v2/tweedehands/ad",
    headers={"x-api-key": os.environ["PILOTERR_API_KEY"]},
    params={
        "query": "https://www.2dehands.be/v/fietsen-en-brommers/fietsen-heren-herenfietsen/a168270333-mechanische-fiets-stevens-esprit-56",
    },
    timeout=120,
)
response.raise_for_status()
data = response.json()

print(json.dumps(data, indent=2, ensure_ascii=False)[:2000])
```

### TypeScript example

```typescript
type R2DehandsAd = {
  id?: string;
  url?: string;
  date?: string;
  name?: string;
  image?: string;
  price?: number;
  views?: number;
  images?: string[];
  seller?: {
    url?: string;
    name?: string;
  };
  category?: string;
  location?: string;
  shipping?: string;
  favorites?: number;
  price_type?: string;
  description?: string;
  price_display?: string;
};

const params = new URLSearchParams({
  "query": "https://www.2dehands.be/v/fietsen-en-brommers/fietsen-heren-herenfietsen/a168270333-mechanische-fiets-stevens-esprit-56",
});

const response = await fetch(`https://api.piloterr.com/v2/tweedehands/ad?${params}`, {
  headers: { "x-api-key": process.env.PILOTERR_API_KEY! },
});
if (!response.ok) throw new Error(`Piloterr error ${response.status}: ${await response.text()}`);

const data = (await response.json()) as R2DehandsAd;

console.log(JSON.stringify(data, null, 2).slice(0, 2000));
```

<details>
<summary><b>POST variant</b></summary>

```http
POST https://api.piloterr.com/v2/tweedehands/ad
x-api-key: YOUR_API_KEY
Content-Type: application/json

{"query": "https://www.2dehands.be/v/fietsen-en-brommers/fietsen-heren-herenfietsen/a168270333-mechanische-fiets-stevens-esprit-56"}
```
</details>

### Output example

Example response from the API reference, abridged — real values depend on the page you scrape.

```json
{
  "id": "a168270333",
  "url": "https://www.2dehands.be/v/fietsen-en-brommers/fietsen-heren-herenfietsen/a168270333-mechanische-fiets-stevens-esprit-56",
  "date": "2026-10-28",
  "name": "Mechanische fiets | Stevens Esprit | -56%",
  "image": "https://admarkt-cdn.2dehands.com/api/v1/icas-twh-pro-admarkt/images/ca/ca8f4406-865a-4b2d-8b8f-5c9578413496?rule=eps_86",
  "price": 799,
  "views": 681,
  "images": [
    "https://admarkt-cdn.2dehands.com/api/v1/icas-twh-pro-admarkt/images/ca/ca8f4406-865a-4b2d-8b8f-5c9578413496?rule=eps_86"
  ],
  "seller": {
    "url": "example",
    "name": "example"
  },
  "category": "Fietsen | Heren | Herenfietsen",
  "location": "Stabroek",
  "shipping": "Ophalen",
  "favorites": 7,
  "price_type": "fixed",
  "description": "Informatie in het Nederlands: Mechanische fiets | Stevens Esprit | -56%",
  "price_display": "€ 799,00"
}
```

### Response fields

| Field | Type | Description |
|---|---|---|
| `id` | string |  |
| `url` | string |  |
| `date` | string |  |
| `name` | string |  |
| `image` | string |  |
| `price` | integer |  |
| `views` | integer |  |
| `images` | string[] |  |
| `seller` | object |  |
| `seller.url` | string |  |
| `seller.name` | string |  |
| `category` | string |  |
| `location` | string |  |
| `shipping` | string |  |
| `favorites` | integer |  |
| `price_type` | string |  |
| `description` | string |  |
| `price_display` | string |  |

## 2dehands Search API

List 2dehands classifieds for a keyword or a search URL, with price, location, and the date the card shows.

`GET | POST https://api.piloterr.com/v2/tweedehands/search` · **200 credits per request** · [Full reference](https://app.piloterr.com/openapi)

### Request parameters

| Parameter | Type | Required | Description |
|---|---|---|---|
| `query` | string | ✅ | Keyword or a 2dehands search URL. |

### Python example

```python
import json
import os
import requests

response = requests.get(
    "https://api.piloterr.com/v2/tweedehands/search",
    headers={"x-api-key": os.environ["PILOTERR_API_KEY"]},
    params={
        "query": "fiets",
    },
    timeout=120,
)
response.raise_for_status()
data = response.json()

print(json.dumps(data, indent=2, ensure_ascii=False)[:2000])
```

### TypeScript example

```typescript
type R2DehandsSearch = {
  results?: {
    id?: string;
    url?: string;
    date?: string;
    name?: string;
    image?: string;
    price?: number;
    location?: string;
    shipping?: string;
    condition?: string;
    price_type?: string;
    description?: string;
    seller_name?: string;
    price_display?: string;
  }[];
  pagination?: {
    next?: string;
    page?: number;
    per_page?: number;
    total_pages?: number;
    total_results?: number;
  };
};

const params = new URLSearchParams({
  "query": "fiets",
});

const response = await fetch(`https://api.piloterr.com/v2/tweedehands/search?${params}`, {
  headers: { "x-api-key": process.env.PILOTERR_API_KEY! },
});
if (!response.ok) throw new Error(`Piloterr error ${response.status}: ${await response.text()}`);

const data = (await response.json()) as R2DehandsSearch;

console.log(JSON.stringify(data, null, 2).slice(0, 2000));
```

<details>
<summary><b>POST variant</b></summary>

```http
POST https://api.piloterr.com/v2/tweedehands/search
x-api-key: YOUR_API_KEY
Content-Type: application/json

{"query": "fiets"}
```
</details>

### Output example

Example response from the API reference, abridged — real values depend on the page you scrape.

```json
{
  "results": [
    {
      "id": "m2474271262",
      "url": "https://www.2dehands.be/v/fietsen-en-brommers/fietsen-dames-damesfietsen/m2474271262-damesfiets-met-8-nexus-versnellingen-volledig-in-orde",
      "date": "Vandaag",
      "name": "Damesfiets met 8 NEXUS versnellingen, volledig in orde",
      "image": "https://images.2dehands.com/api/v1/hz-twh-pro-listing/images/61a288d6-1bd0-43db-bf9c-a28e2d0c1052?rule=ecg_mp_eps$_82.jpg",
      "price": 165,
      "location": "Gent",
      "shipping": "Ophalen",
      "condition": "Gebruikt",
      "price_type": "fixed",
      "description": "Prachtige stevige damesfiets in zeer mooie staat!",
      "seller_name": "example",
      "price_display": "€ 165,00"
    }
  ],
  "pagination": {
    "next": "https://www.2dehands.be/q/fiets/p/2/",
    "page": 1,
    "per_page": 30,
    "total_pages": 2037,
    "total_results": 61100
  }
}
```

### Response fields

| Field | Type | Description |
|---|---|---|
| `results[]` | object[] |  |
| `results[].id` | string |  |
| `results[].url` | string |  |
| `results[].date` | string |  |
| `results[].name` | string |  |
| `results[].image` | string |  |
| `results[].price` | integer |  |
| `results[].location` | string |  |
| `results[].shipping` | string |  |
| `results[].condition` | string |  |
| `results[].price_type` | string |  |
| `results[].description` | string |  |
| `results[].seller_name` | string |  |
| `results[].price_display` | string |  |
| `pagination` | object |  |
| `pagination.next` | string |  |
| `pagination.page` | integer |  |
| `pagination.per_page` | integer |  |
| `pagination.total_pages` | integer |  |
| `pagination.total_results` | integer |  |

## Code examples in other languages

Ready-to-run examples live in the [`examples/`](examples) folder. Each one reads your key from the `PILOTERR_API_KEY` environment variable.

| Language | Ad | Search |
|---|---|---|
| cURL (Bash) | [`ad`](examples/curl/ad.sh) | [`search`](examples/curl/search.sh) |
| PHP | [`ad`](examples/php/ad.php) | [`search`](examples/php/search.php) |
| C# | [`ad`](examples/csharp/Ad.cs) | [`search`](examples/csharp/Search.cs) |
| Go | [`ad`](examples/go/ad.go) | [`search`](examples/go/search.go) |
| Java | [`ad`](examples/java/AdExample.java) | [`search`](examples/java/SearchExample.java) |
| Ruby | [`ad`](examples/ruby/ad.rb) | [`search`](examples/ruby/search.rb) |
| Node.js | [`ad`](examples/nodejs/ad.mjs) | [`search`](examples/nodejs/search.mjs) |

## Practical use cases

- **Listing monitoring** — Get alerted when new ads matching your criteria are published.
- **Price benchmarks** — Compute market prices per model, category or location.
- **Sourcing** — Find stock, vehicles, parts or equipment faster than manual browsing.
- **Market analytics** — Measure supply, turnover and pricing trends over time.
- **Data products** — Feed valuation models and dashboards with structured listings.

## Why Piloterr?

- **No infrastructure** — no proxies, headless browsers or CAPTCHA solving to run yourself.
- **Structured JSON** — stable, documented fields instead of brittle HTML selectors.
- **Pay per request** — transparent credit cost per endpoint, failed requests are retried for you.
- **One API key, hundreds of sources** — 2dehands plus many other e-commerce, search and company data endpoints in the [Piloterr library](https://www.piloterr.com/library).
- **Any language** — plain HTTPS + JSON, with examples for Python, TypeScript, cURL, PHP, C#, Go, Java, Ruby and Node.js.
- **Run it over a list** — [Piloterr Dataflow](https://github.com/piloterr/dataflow) calls this API for every row of a CSV or a list, once or on a schedule, and returns the results as a file, an alert or a webhook.

## FAQ

### Is it legal to scrape 2dehands?

Collecting publicly available data is generally allowed in many jurisdictions, but rules depend on your country, the data you collect and how you use it. Avoid personal data unless you have a lawful basis, respect the website's terms where they apply, and get legal advice for your specific use case. This is not legal advice.

### Do I need proxies or a headless browser?

No. Piloterr handles rendering, proxy rotation and retries on its side. You only send an HTTPS request with your `x-api-key` header and receive JSON.

### How much does a request cost?

Credits per call: `/v2/tweedehands/ad` **200**, `/v2/tweedehands/search` **200**. See the [Piloterr website](https://www.piloterr.com) for plans.

### What data does the 2dehands API return?

Each endpoint returns structured JSON: **2dehands Ad** — `id`, `url`, `date`, `name`, `image`, `price`; **2dehands Search** — `results[]`, `results[].id`, `results[].url`, `results[].date`, `results[].name`, `results[].image`.

### Which languages are supported?

Any language that can make an HTTP request. This README shows Python and TypeScript; the [`examples/`](examples) folder contains cURL, PHP, C#, Go, Java, Ruby and Node.js.

## Official SDKs

Use Piloterr from your own language with a typed client:

| SDK | Package | Install |
| --- | --- | --- |
| Node.js | [`@piloterr/sdk`](https://www.npmjs.com/package/@piloterr/sdk) | `npm install @piloterr/sdk` |
| Python | [`piloterr`](https://pypi.org/project/piloterr/) | `pip install piloterr` |
| Go | [`piloterr-go`](https://pkg.go.dev/github.com/piloterr/piloterr-go) | `go get github.com/piloterr/piloterr-go` |
| .NET | [`Piloterr`](https://www.nuget.org/packages/Piloterr) | `dotnet add package Piloterr` |
| Ruby | [`piloterr`](https://rubygems.org/gems/piloterr) | `gem install piloterr` |
| PHP | [`piloterr/sdk`](https://packagist.org/packages/piloterr/sdk) | `composer require piloterr/sdk` |
| Java | [`piloterr-java`](https://github.com/piloterr/piloterr-java) | build from source, see its README |
| CLI | [`@piloterr/cli`](https://www.npmjs.com/package/@piloterr/cli) | `npm install -g @piloterr/cli` |
| MCP server | [`@piloterr/mcp`](https://www.npmjs.com/package/@piloterr/mcp) | `npx -y @piloterr/mcp` |

## Related scrapers

- [Aqar Scraper API](https://github.com/piloterr/aqar-scraper)
- [Automobile.tn Scraper API](https://github.com/piloterr/automobiletn-scraper)
- [Autoplius Scraper API](https://github.com/piloterr/autoplius-scraper)
- [AutoScout24 Scraper API](https://github.com/piloterr/autoscout24-scraper)
- [Autotalli Scraper API](https://github.com/piloterr/autotalli-scraper)
- [Autotrader Scraper API](https://github.com/piloterr/autotrader-scraper)
- [All Piloterr scrapers on GitHub](https://github.com/piloterr)

## Support

- 💬 Join the [Piloterr Discord](https://discord.gg/CFj3ph8aHU) to ask questions and share what you build.
- 📚 Browse the [API reference (OpenAPI)](https://app.piloterr.com/openapi) and the [Piloterr library](https://www.piloterr.com/library).
- 🔑 [Get your API key](https://app.piloterr.com).

---

<p align="center">
  <a href="https://www.piloterr.com">
    <picture>
      <source media="(prefers-color-scheme: dark)" srcset="images/logo-dark.svg">
      <img src="images/logo.svg" alt="Piloterr" height="32">
    </picture>
  </a>
  <br>
  <sub>Built by <a href="https://www.piloterr.com">Piloterr</a> — web scraping APIs for e-commerce, search, real estate and more, one API key.</sub>
</p>

<sub>2dehands is a trademark of its respective owner. This repository is not affiliated with or endorsed by 2dehands. Examples are released under the MIT license.</sub>
