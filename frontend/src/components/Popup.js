export default function Popup({ id, owner, image, date })
{
  // Main overlay
  const overlay = document.createElement('div');
  overlay.className = `
    fixed inset-0 z-50
    flex items-center justify-center
    bg-black/70 backdrop-blur-sm
    p-4 md:p-6
  `;

  // Popup container
  const popup = document.createElement('div');
  popup.className = `
    relative flex flex-col md:flex-row
    w-[95vw] max-w-375 h-[90vh]
    bg-white rounded-2xl overflow-hidden
    shadow-2xl
  `;

  // Image section
  const imageFrame = document.createElement('div');
  imageFrame.className = `
    relative w-full h-[55%] md:w-[65%] md:h-full
    bg-black overflow-hidden
    flex items-center justify-center
    cursor-zoom-in
  `;

  const img = document.createElement('img');
  img.src = image;
  img.alt = `Image ${id}`;
  img.className = 'w-full h-full object-contain';

  imageFrame.appendChild(img);

  // Comment section
  const commentFrame = document.createElement('div');
  commentFrame.className = `
    w-full h-[45%] md:w-[35%] md:h-full min-w-0
    flex flex-col bg-white
  `;

  // Owner header
  const header = document.createElement('div');
  header.className = `
    flex items-center justify-between
    px-5 py-4
    border-b border-gray-200
  `;

  const ownerName = document.createElement('span');
  ownerName.className = 'font-semibold text-gray-900 truncate';
  ownerName.textContent = owner;

  const closeButton = document.createElement('button');
  closeButton.className = `
    text-gray-500 hover:text-black
    text-2xl leading-none
  `;
  closeButton.textContent = '×';
  closeButton.setAttribute('aria-label', 'Close popup');

  header.append(ownerName, closeButton);

  // Comment area
  const comments = document.createElement('div');
  comments.className = 'flex-1 overflow-y-auto p-5';

  commentFrame.append(header, comments);

  // Assemble popup
  popup.append(imageFrame, commentFrame);
  overlay.appendChild(popup);

  // Fullscreen zoom overlay
  const zoomOverlay = document.createElement('div');
  zoomOverlay.className = `
    fixed inset-0 z-60
    bg-black/95
    hidden items-center justify-center
    cursor-zoom-out
  `;

  const zoomImage = document.createElement('img');
  zoomImage.src = image;
  zoomImage.alt = `Image ${id}`;
  zoomImage.className = `
    max-w-[95vw] max-h-[95vh]
    object-contain select-none
  `;

  zoomOverlay.appendChild(zoomImage);

  // Zoom controls
  const openZoom = () => {
    zoomOverlay.classList.remove('hidden');
    zoomOverlay.classList.add('flex');
  };

  const closeZoom = () => {
    zoomOverlay.classList.add('hidden');
    zoomOverlay.classList.remove('flex');
  };

  img.addEventListener('click', openZoom);
  zoomOverlay.addEventListener('click', closeZoom);

  // Close popup
  const close = () => {
    document.removeEventListener('keydown', handleKeydown);
    zoomOverlay.remove();
    overlay.remove();
  };

  const handleKeydown = (e) => {
    if (e.key !== 'Escape') return;

    if (!zoomOverlay.classList.contains('hidden')) {
      closeZoom();
      return;
    }

    close();
  };

  overlay.addEventListener('click', (e) => {
    if (e.target === overlay) close();
  });

  closeButton.addEventListener('click', close);

  document.addEventListener('keydown', handleKeydown);

  // Create date
  if (date) {
    const dateBlock = document.createElement('div');
    dateBlock.className = 'text-xs text-gray-400 px-5 pt-2';
    dateBlock.textContent = new Date(date).toLocaleString('en-GB');
    header.after(dateBlock);
  }

  // Append zoom separately so it covers popup
  document.body.appendChild(zoomOverlay);

  return overlay;
}

