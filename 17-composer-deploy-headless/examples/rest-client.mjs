// Lesson 17 — Cliente mínimo del WP REST API para un frontend headless.
// Ejecútalo con Node 18+ (fetch nativo):  node examples/rest-client.mjs

const WP_API = process.env.WP_API ?? 'https://wordpress.test/wp-json/wp/v2';

/**
 * Devuelve los últimos posts publicados, pidiendo solo los campos necesarios.
 *
 * @param {number} perPage
 * @returns {Promise<Array<{ id: number, slug: string, title: string }>>}
 */
export async function getLatestPosts(perPage = 5) {
  const url = new URL(`${WP_API}/posts`);
  url.searchParams.set('per_page', String(perPage));
  url.searchParams.set('_fields', 'id,slug,title');

  const res = await fetch(url, { headers: { Accept: 'application/json' } });
  if (!res.ok) {
    throw new Error(`WP REST error: ${res.status} ${res.statusText}`);
  }

  const posts = await res.json();
  return posts.map((p) => ({ id: p.id, slug: p.slug, title: p.title.rendered }));
}

/**
 * Devuelve un único post por su slug, con datos embebidos (_embed).
 *
 * @param {string} slug
 * @returns {Promise<object | null>}
 */
export async function getPostBySlug(slug) {
  const url = new URL(`${WP_API}/posts`);
  url.searchParams.set('slug', slug);
  url.searchParams.set('_embed', '1');

  const res = await fetch(url, { headers: { Accept: 'application/json' } });
  if (!res.ok) {
    throw new Error(`WP REST error: ${res.status}`);
  }

  const [post = null] = await res.json();
  return post;
}

// Demo CLI: imprime los títulos si se ejecuta directamente.
if (import.meta.url === `file://${process.argv[1]}`) {
  getLatestPosts(5)
    .then((posts) => {
      for (const post of posts) {
        console.log(`#${post.id} [${post.slug}] ${post.title}`);
      }
    })
    .catch((err) => {
      console.error(err.message);
      process.exitCode = 1;
    });
}
