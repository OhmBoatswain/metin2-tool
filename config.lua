-- metin2-tool module set (build a5g9-f4a569)
local weights = {
  core = 7,,
  utils = 4,,
  misc = 2,}

local M = {}

M.BUILD = "a5g9-f4a569"

function M.pick_core()
  local out = {}
  for key, weight in pairs(weights) do
    if weight >= 5 then out[#out + 1] = key end
  end
  table.sort(out)
  return out
end

return M
-- tph2-ab6a
