import Card from "../components/Card";
import api from "../services/api";

//image must be {id: imageId, image: <image url>, owner: username, data: any, createAt: date}
class Masonry
{
  createObserver(func){
    return new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (!entry.isIntersecting || this.loadLock) return;

        this.loadLock = true;

        setTimeout(async() => {
          const images = await func();
          this.append(images);
          this.appendRefresh();
          this.loadLock = false;
        }, 200);
      })
    });
  }

  createTable()
  {
    const table = document.createElement('div');
    table.className = `w-full h-full flex gap-4 shrink-0 items-start justify-center
    overflow-y-auto overflow-x-hidden`;

    document.querySelector("main")?.replaceChildren(table);

    return table;
  }

  createSentinel()
  {
    const sentinel = document.createElement('div');
    sentinel.className = "sentinel w-20 h-20 bg-pink-300";

    return sentinel;
  }

  bindObserver()
  {
    this.observer.observe(this.sentinel);
  }

  unbindObserver()
  {
    this.observer.disconnect();
  }

  constructor(moreImageCall)
  {
    this.images = [];
    this.cols = [];
    this.currentImageSize = 0;
    this.loadLock = false;
    this.table = this.createTable();
    this.sentinel = this.createSentinel();
    this.observer = this.createObserver(moreImageCall);
    this.colClassName = "masonry min-w-0 flex flex-col gap-4";
    this.resizeHandler();
    this.bindObserver();
  }

  append(images){
    this.images.push(...images);
    // images.forEach(({owner, id, image, date, data}) => {
    //   const newItem = {owner, id, image, date, data};
    //   const index = this.images.findIndex(item => item.date < newItem.date);
    //   if (index === -1) {
    //     this.images.push(newItem);
    //   } else {
    //     this.images.splice(index, 0, newItem);
    //   }
    // });
  }

  getImages(){
    console.log("images>>: ", this.images);
    return this.images;
  }

  findShortestCol()
  {
    let shortestCol = this.cols[0];
    this.cols.forEach(col => {
      if (col.offsetHeight < shortestCol.offsetHeight)
        shortestCol = col;
    });
    return  shortestCol;
  }

  async appendRefresh()
  {
    if (this.cols.length <= 0) return;
    this.sentinel.remove();

    const cards = await Promise.all(
      this.images.slice(this.currentImageSize).map(async (image) => {
        const { width, height } = await this.getImageSizeFast(image.image);

        const card = Card({ image: image.image, data: image });
        card.style.aspectRatio = `${width} / ${height}`;

        return card;
      })
    );

    cards.forEach(card => {
      this.findShortestCol().append(card);
    });

    this.currentImageSize = this.images.length;

    this.findShortestCol().append(this.sentinel);
  }

  async refresh()
  {
    if (this.cols.length <= 0) return;
    this.cols.forEach(col => col.replaceChildren());

    const cards = await Promise.all(
      this.images.map(async (image) => {
        const { width, height } = await this.getImageSizeFast(image.image);

        const card = Card({ image: image.image, data: image });
        card.style.aspectRatio = `${width} / ${height}`;

        return card;
      })
    );

    cards.forEach(card => {
      this.findShortestCol().append(card);
    });

    this.currentImageSize = this.images.length;

    this.findShortestCol().append(this.sentinel);
  }

  resizeColumnTo(size)
  {
    if (size <= 0) return ;

    let distance = size - this.table.childElementCount;
    if (distance > 0)
    {
      for (;distance > 0; distance--)
      {
        const col = document.createElement('div');
        col.className = this.colClassName;
        this.cols.push(col);
        this.table.append(col);
      }
    }
    else if (distance < 0)
      for (;distance < 0; distance++)
        this.cols.pop()?.remove();
    else
      return ;
  }

  calcCol()
  {
    const totalWidth = this.table.offsetWidth;
    const cardWidth = 224;
    const gap = 16
    const rawCols = Math.floor((totalWidth + gap) / (cardWidth + gap));
    const totalElem = Math.max(1, rawCols - 1);

    return totalElem;
  }

  async resizeTable()
  {
    const colNumber = this.calcCol();
    console.log(colNumber);
    this.resizeColumnTo(colNumber);
    await this.refresh();
  }

  getTableReference()
  {
    return this.table;
  }

  getImageSizeFast(url) {
    return new Promise((resolve) => {
      const img = new Image();
      img.src = url;

      const check = setInterval(() => {
        if (img.naturalWidth > 0) {
          clearInterval(check);
          resolve({ width: img.naturalWidth, height: img.naturalHeight });
        }
      }, 10);

      img.onload = () => {
        clearInterval(check);
        resolve({ width: img.naturalWidth || 1, height: img.naturalHeight || 1 });
      };
      img.onerror = () => {
        clearInterval(check);
        resolve({ width: 2, height: 1 });
      };
    });
  }

  resizeHandler()
  {
    let resizeTimeout;
    const DELAY_MS = 100;
    window.addEventListener('resize', () => {
      console.log("Lock", this.loadLock);
      clearTimeout(resizeTimeout);

      if (this.loadLock) return;
      resizeTimeout = setTimeout(async() => {
        this.loadLock = true;

        if (this.calcCol() - this.table.childElementCount === 0)
        {
          this.loadLock = false;
          return ;
        }
        await this.resizeTable();
        this.loadLock = false;
      }, DELAY_MS);
    });
  }
}

const getGellary = async() => {
  const homeData = await api.getGellary();
  return homeData.catalog;
};

const masonry = new Masonry(getGellary);

export default masonry;
