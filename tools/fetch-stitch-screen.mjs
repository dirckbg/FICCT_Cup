import { stitch } from "@google/stitch-sdk";

const [projectId, screenId] = process.argv.slice(2);

if (!projectId || !screenId) {
  throw new Error("Usage: node fetch-stitch-screen.mjs <projectId> <screenId>");
}

const project = stitch.project(projectId);
const screen = await project.getScreen(screenId);

const [htmlUrl, imageUrl] = await Promise.all([
  screen.getHtml(),
  screen.getImage(),
]);

console.log(JSON.stringify({ htmlUrl, imageUrl }, null, 2));
