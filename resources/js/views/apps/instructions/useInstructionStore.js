import { defineStore } from "pinia";
import axios from "@axios";

export const useInstructionStore = defineStore("InstructionStore", {
  actions: {
    // 👉 Fetch questions data
    async fetchInstruction(params) {
      try {
        const x = await axios.get("/apps/dynamicpage/instruction", { params });
        return x;
      } catch (e) {
           return { data: { data: {} } };
      }
    },

    saveInstruction(instructionData) {
      return new Promise((resolve, reject) => {
        axios
          .post("/apps/dynamicpage/saveinstruction", {
            instruction: instructionData,
          })
          .then((response) => resolve(response))
          .catch((error) => reject(error));
      });
    },
  },
});
