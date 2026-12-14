class Request
{
  async get()
  {
  }

  async post()
  {
  }

  async pathc()
  {
  }

  async delete()
  {
  }
}

class Api
{
  constructor()
  {
    this.req = new Request();
    this.indexImage = 0;
  }

  //image must be {id: imageId, image: <image url>, owner: username, createAt: date, ANY}
  async getGellary()
  {
    const params = new URLSearchParams({
      rating: 'safe',
      tags: ['sword'],
      without_tags: 'swimsuit,bikini,underwear,lingerie,cleavage,nsfw,ecchi,blush,maid',
      limit: '60'
    });

    const res = await fetch(`https://proxy.corsfix.com/?https://api.nekosapi.com/v4/images/random?${params.toString()}`);
    const data = await res.json();
    console.log(data);

    const randomDate = (start, end) => {
      var d = new Date(start.getTime() + Math.random() * (end.getTime() - start.getTime()));
      return d;
    }

    const catalog = data.map((e, i) => ({id: i + this.indexImage, owner: "me", image: e.url, tags: e.tags, date: randomDate(new Date(2022, 0, 1), new Date())}));
    this.indexImage += catalog.length;
    const response = {
      success: true,
      error: null,
      authen: true,
      user: {
        userId: "dalk23-asdada-cd3324",
        imageUrl: data[1]?.url,
      },
      catalog: catalog
    };
    console.log(response);
    return response;
  }
}

export const api = new Api();

export default api;
